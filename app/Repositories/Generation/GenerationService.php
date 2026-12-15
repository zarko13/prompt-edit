<?php

namespace App\Repositories\Generation;

use App\Constants\Number;
use App\Dto\Generation\ActualCostBreakdownDto;
use App\Dto\Generation\CostBreakdownDto;
use App\Dto\Generation\EstimatedCostBreakdownDto;
use App\Dto\Generation\GenerationEstimateDto;
use App\Dto\Generation\TokenBreakdownDto;
use App\DTO\PixelForge\TokenConfigDto;
use App\DTO\PixelForge\TokenRatesDto;
use App\Enum\Balance\Type;
use App\Enum\Generation\Quality;
use App\Enum\Generation\Size;
use App\Enum\Generation\Status;
use App\Enum\GenerationBreakdown\Type as GenerationBreakdownType;
use App\Enum\Transaction\Type as TransactionType;
use App\Events\GenerationUpdated;
use App\Exceptions\PixelForgeException;
use App\Models\Generation;
use App\Models\GenerationBreakdown;
use App\Models\User;
use App\Repositories\Balance\BalanceRepository;
use App\Repositories\Balance\BalanceService;
use App\Repositories\PixelForge\PixelForgeService;
use App\Repositories\ServiceResponse;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GenerationService
{
    private static function calculatePromptTokens(string $prompt, int $charsPerToken, float $variance): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $numberOfChars = grapheme_strlen($prompt);
            $tokens = bcceil(bcdiv($numberOfChars, $charsPerToken));
            $variance = bcceil(bcmul($tokens, $variance));
            $tokensWithVariance = bcadd($tokens, $variance);

            $data["tokens"] = $tokensWithVariance;
        } catch (Exception $error) {
            Log::error("Failed to calculate prompt tokens.Error:" . $error);
            $errors[] = "Failed to calculate prompt tokens";
        }

        return new ServiceResponse($errors, $data);
    }

    private static function calculateReferenceImagesTokens(array $referenceImages, int $tokensPerImage): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $tokens = bcmul(count($referenceImages), $tokensPerImage);

            $data["tokens"] = $tokens;
        } catch (Exception $error) {
            Log::error("Failed to calculate reference images tokens.Error:" . $error);
            $errors[] = "Failed to calculate reference images tokens";
        }

        return new ServiceResponse($errors, $data);
    }

    private static function calculateTokens(string $prompt, Size $size, Quality $quality, array $referenceImages, TokenConfigDto $tokenConfig): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $promptTokens = self::calculatePromptTokens($prompt, $tokenConfig->charactersPerTextToken, $tokenConfig->textTokenVariance)->returnOrFail()->data["tokens"];
            $imagesTokens = self::calculateReferenceImagesTokens($referenceImages, $tokenConfig->perReferenceImage)->returnOrFail()->data["tokens"];
            $outputTokens = $tokenConfig->output->forQuality($quality)->forSize($size);
            $reasoningTokens = $tokenConfig->reasoning->forQuality($quality)->max;

            $data["tokens"] = new TokenBreakdownDto($promptTokens, $imagesTokens, $outputTokens, $reasoningTokens);
        } catch (Exception $error) {
            Log::error("Failed to calculate tokens.Error:" . $error);
            $errors[] = "Failed to calculate tokens";
        }

        return new ServiceResponse($errors, $data);
    }

    private static function calculateTokensCost(TokenBreakdownDto $tokens, TokenRatesDto $rates): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $promptCost = self::calculateTokenCost($tokens->promptTokens, $rates->inputTextTokens)->returnOrFail()->data["cost"];
            $imagesCost = self::calculateTokenCost($tokens->imagesTokens, $rates->inputImageTokens)->returnOrFail()->data["cost"];
            $outputCost = self::calculateTokenCost($tokens->outputTokens, $rates->outputTokens)->returnOrFail()->data["cost"];
            $reasoningCost = self::calculateTokenCost($tokens->reasoningTokens, $rates->reasoningTokens)->returnOrFail()->data["cost"];

            $data["costs"] = new CostBreakdownDto($promptCost, $imagesCost, $outputCost, $reasoningCost);
        } catch (Exception $error) {
            Log::error("Failed to calculate tokens cost.Error:" . $error);
            $errors[] = "Failed to calculate tokens cost";
        }

        return new ServiceResponse($errors, $data);
    }

    private static function calculateTokenCost(int $tokens, string $rate): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $cost = bcdiv(bcmul($tokens, $rate), Number::TOKENS_UNIT);

            $data["cost"] = $cost;
        } catch (Exception $error) {
            Log::error("Failed to calculate tokens cost.Error:" . $error);
            $errors[] = "Failed to calculate tokens cost";
        }

        return new ServiceResponse($errors, $data);
    }

    public static function estimateGenration(string $prompt, Size $size, Quality $quality, array $referenceImages): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {
            $prices = PixelForgeService::getPrices()->returnOrFail()->data["prices"];

            $tokenBrakedown = self::calculateTokens($prompt, $size, $quality, $referenceImages, $prices->tokens)->returnOrFail()->data["tokens"];
            $costBrakedown = self::calculateTokensCost($tokenBrakedown, $prices->rates)->returnOrFail()->data["costs"];
            $estimatedCosts = EstimatedCostBreakdownDto::fromCosts($costBrakedown);

            $data["estimate"] = new GenerationEstimateDto($tokenBrakedown, $estimatedCosts, $prices);
        } catch (Exception $error) {
            Log::error("Failed to estiamte genration.Error:" . $error);
            $errors[] = "Failed to estiamte genration";
        }

        return new ServiceResponse($errors, $data);
    }

    public static function createGenration(User $user, string $prompt, Size $size, Quality $quality, array $referenceImages): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            if (count($referenceImages) > Number::MAX_REFERENCE_IMAGES) {
                return new ServiceResponse(["Maximum " . Number::MAX_REFERENCE_IMAGES . " reference images are allowed"], $data);
            }

            if (grapheme_strlen($prompt) > Number::MAX_CHARS) {
                return new ServiceResponse(["Maximum " . Number::MAX_CHARS . " chars is allowed"], $data);
            }

            $unresolvedGenrationsCount = GenerationRepository::getUserUnresolvedGenrationsCount($user);
            if ($unresolvedGenrationsCount) {
                return new ServiceResponse(["Please wait for your current generations to finish before starting a new one"], $data);
            }

            $availableBalance = BalanceRepository::getClientBalanceOrFail($user, Type::AVAILABLE);
            $reservationBalance = BalanceRepository::getClientBalanceOrFail($user, Type::RESERVATION);

            $estimate = self::estimateGenration($prompt, $size, $quality, $referenceImages)->returnOrFail()->data["estimate"];

            if ($estimate->costs->total > $availableBalance->balance) {
                return new ServiceResponse(["Insufficient balance"], $data);
            }

            DB::beginTransaction();

            $generation = Generation::create([
                "user_id" => $user->id,
                "reference" => Str::uuid(),
                "prompt" => $prompt,
                "size" => $size,
                "quality" => $quality,
                "reference_images" => $referenceImages,
                "status" => Status::QUEUED,
                "markup_percentage" => $estimate->costs->markupPercentage
            ]);

            GenerationBreakdown::create([
                "generation_id" => $generation->id,
                "type" => GenerationBreakdownType::ESTIMATE,
                "prompt_tokens" => $estimate->tokens->promptTokens,
                "prompt_rate" => $estimate->prices->rates->inputTextTokens,
                "prompt_cost" => $estimate->costs->promptCost,
                "images_tokens" => $estimate->tokens->imagesTokens,
                "images_rate" => $estimate->prices->rates->inputImageTokens,
                "images_cost" => $estimate->costs->imagesCost,
                "output_tokens" => $estimate->tokens->outputTokens,
                "output_rate" => $estimate->prices->rates->outputTokens,
                "output_cost" => $estimate->costs->outputCost,
                "reasoning_tokens" => $estimate->tokens->reasoningTokens,
                "reasoning_rate" => $estimate->prices->rates->reasoningTokens,
                "reasoning_cost" => $estimate->costs->reasoningCost,
                "tokens" => $estimate->tokens->totalTokens,
                "provider_cost" => $estimate->costs->providerCost,
                "profit" => $estimate->costs->profit,
                "total" => $estimate->costs->total,
            ]);

            BalanceService::storeTxAndUpdateBalances($generation, $estimate->costs->total, TransactionType::RESERVATION, $availableBalance, $reservationBalance, $user)->returnOrFail();
            $providerReference = PixelForgeService::createGeneration($generation)->returnOrFail()->data["reference"];
            $generation->update(["provider_reference" => $providerReference]);


            DB::commit();

            GenerationUpdated::dispatch($generation);

            $data["generation"] = $generation;
        } catch (PixelForgeException $error) {
            DB::rollBack();
            Log::error("Failed to create generation.Error:" . $error);
            $errors[] = $error->getMessage();
        } catch (Exception $error) {
            DB::rollBack();
            Log::error("Failed to create generation.Error:" . $error);
            $errors[] = "Failed to create generation";
        }

        return new ServiceResponse($errors, $data);
    }

    public static function handleProcessingWebhook(Generation $generation): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            if ($generation->status != Status::QUEUED) {
                return new ServiceResponse($errors, ["generation" => $generation]);
            }

            $generation->update([
                "status" => Status::PROCESSING
            ]);


            GenerationUpdated::dispatch($generation);

            $data["generation"] = $generation->fresh();
        } catch (Exception $error) {
            Log::error("Failed to handle processing webhook.Error:" . $error);
            $errors[] = "Failed to handle processing webhook";
        }

        return new ServiceResponse($errors, $data);
    }

    public static function handleFailedWebhook(Generation $generation, array $payload): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            if (!in_array($generation->status, [Status::QUEUED, Status::PROCESSING])) {
                return new ServiceResponse($errors, ["generation" => $generation]);
            }

            $availableBalance = BalanceRepository::getClientBalanceOrFail($generation->user, Type::AVAILABLE);
            $reservationBalance = BalanceRepository::getClientBalanceOrFail($generation->user, Type::RESERVATION);

            DB::beginTransaction();

            $generation->update([
                "status" => Status::FAILED,
                "error" => $payload["data"]["object"]["error"]
            ]);

            BalanceService::storeTxAndUpdateBalances($generation, $generation->estimateBreakdown->total, TransactionType::REFUND, $reservationBalance, $availableBalance, $generation->user)->returnOrFail();

            DB::commit();

            GenerationUpdated::dispatch($generation);

            $data["generation"] = $generation->fresh();
        } catch (Exception $error) {
            DB::rollBack();
            Log::error("Failed to handle failed webhook.Error:" . $error);
            $errors[] = "Failed to handle failed webhook";
        }

        return new ServiceResponse($errors, $data);
    }

    public static function handleSucceededdWebhook(Generation $generation, array $payload): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            if (!in_array($generation->status, [Status::QUEUED, Status::PROCESSING])) {
                return new ServiceResponse($errors, ["generation" => $generation]);
            }

            $tokensBreakedown = new TokenBreakdownDto(
                $payload["data"]["object"]["usage"]["input_text_tokens"],
                $payload["data"]["object"]["usage"]["input_image_tokens"],
                $payload["data"]["object"]["usage"]["output_tokens"],
                $payload["data"]["object"]["usage"]["reasoning_tokens"]
            );

            $tokenRates = new TokenRatesDto(
                $payload["data"]["object"]["rates"]["input_text_tokens"],
                $payload["data"]["object"]["rates"]["input_image_tokens"],
                $payload["data"]["object"]["rates"]["output_tokens"],
                $payload["data"]["object"]["rates"]["reasoning_tokens"]
            );

            $costsBreakdown = self::calculateTokensCost($tokensBreakedown, $tokenRates)->returnOrFail()->data["costs"];

            $availableBalance = BalanceRepository::getClientBalanceOrFail($generation->user, Type::AVAILABLE);
            $reservationBalance = BalanceRepository::getClientBalanceOrFail($generation->user, Type::RESERVATION);
            $platformBalance = BalanceRepository::getPlatfromBalanceOrFail();



            $markupAmount = bcdiv(bcmul($costsBreakdown->providerCost, $generation->markup_percentage), 100);
            $calculatedTotal = bcadd($costsBreakdown->providerCost, $markupAmount);
            $reservedAmount = $generation->estimateBreakdown->total;

            $captureAmount = $calculatedTotal > $reservedAmount
                ? $reservedAmount
                : $calculatedTotal;
            $refundAmount = bcsub($reservedAmount, $captureAmount);
            $costsBreakdown = ActualCostBreakdownDto::fromCosts($costsBreakdown, $captureAmount);

            DB::beginTransaction();

            $generation->update([
                "status" => Status::SUCCEEDED,
                "image_url" => $payload["data"]["object"]["image_url"],
                "image_url_expires_at" => Carbon::parse($payload["data"]["object"]["image_url_expires_at"]),
                "completed_at" => Carbon::parse($payload["data"]["object"]["completed_at"])
            ]);

            GenerationBreakdown::create([
                "generation_id" => $generation->id,
                "type" => GenerationBreakdownType::ACTUAL,
                "prompt_tokens" => $tokensBreakedown->promptTokens,
                "prompt_rate" => $tokenRates->inputTextTokens,
                "prompt_cost" => $costsBreakdown->promptCost,
                "images_tokens" => $tokensBreakedown->imagesTokens,
                "images_rate" => $tokenRates->inputImageTokens,
                "images_cost" => $costsBreakdown->imagesCost,
                "output_tokens" => $tokensBreakedown->outputTokens,
                "output_rate" => $tokenRates->outputTokens,
                "output_cost" => $costsBreakdown->outputCost,
                "reasoning_tokens" => $tokensBreakedown->reasoningTokens,
                "reasoning_rate" => $tokenRates->reasoningTokens,
                "reasoning_cost" => $costsBreakdown->reasoningCost,
                "tokens" => $tokensBreakedown->totalTokens,
                "provider_cost" => $costsBreakdown->providerCost,
                "profit" => $costsBreakdown->profit,
                "total" => $costsBreakdown->total,
            ]);

            if ($refundAmount > 0) {
                BalanceService::storeTxAndUpdateBalances($generation, $refundAmount, TransactionType::REFUND, $reservationBalance, $availableBalance, $generation->user)->returnOrFail();
            }

            BalanceService::storeTxAndUpdateBalances($generation, $captureAmount, TransactionType::CAPTURE, $reservationBalance, $platformBalance, $generation->user)->returnOrFail();
            BalanceService::storeTxAndUpdateBalances($generation, $costsBreakdown->providerCost, TransactionType::PROVIDER_PAYMENT, $platformBalance, null)->returnOrFail();


            DB::commit();

            GenerationUpdated::dispatch($generation);
            
            $data["generation"] = $generation->fresh();
        } catch (Exception $error) {
            DB::rollBack();
            Log::error("Failed to handle succeededd webhook.Error:" . $error);
            $errors[] = "Failed to handle succeededd webhook";
        }

        return new ServiceResponse($errors, $data);
    }


    public static function getUserDashboardStats(User $user, Carbon $fromDate, Carbon $toDate): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {
            $countByStatus = [];
            foreach (Status::cases() as $status) {
                $countByStatus[] = [
                    "key" => $status->value,
                    "label" => $status->label(),
                    "count" => GenerationRepository::getUserGenerationsCountByStatusInRange($user, $status, $fromDate, $toDate)
                ];
            }

            $total = GenerationRepository::getUserTotalInRange($user, $fromDate, $toDate);


            $data["count_by_status"] = $countByStatus;
            $data["total"] = $total;

        } catch (Exception $error) {
            Log::error("Failed to get user dashboard stats.Error:" . $error);
            $errors[] = "Failed to get user dashboard stats";
        }

        return new ServiceResponse($errors, $data);
    }


    public static function getAdminDashboardStats(Carbon $fromDate, Carbon $toDate, ?User $user = null): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {
            $countByStatus = [];
            $statsByDay = [];
            $totals = [
                "generations" => 0,
                "input_text_tokens" => 0,
                "input_image_tokens" => 0,
                "output_tokens" => 0,
                "reasoning_tokens" => 0,
                "total_tokens" => 0,
                "total" => "0",
                "provider_cost" => "0",
                "profit" => "0"
            ];

            foreach(Status::cases() as $status){
                $countByStatus[] = [
                    "key" => $status->value,
                    "label" => $status->label(),
                    "count" => GenerationRepository::getNumberOfGenrationByStatusInRange($status, $fromDate, $toDate, $user)
                ];
            }

            $dailyStats = GenerationRepository::getDailyStatsInRange($fromDate, $toDate, $user);


            foreach($dailyStats as $day){
                $stats = [
                    "date" => $day->date
                ];

                foreach(["generations", "input_text_tokens", "input_image_tokens", "output_tokens", "reasoning_tokens", "total_tokens"] as $field){
                    $stats[$field] = (int) $day->$field;
                    $totals[$field] += $stats[$field];
                }

                foreach(["total", "provider_cost", "profit"] as $field){
                    $stats[$field] = $day->$field;
                    $totals[$field] = bcadd($totals[$field], $stats[$field]);
                }

                $statsByDay[] = $stats;
            }

            $data["count_by_status"] = $countByStatus;
            $data["daily_stats"] = $statsByDay;
            $data["totals"] = $totals;

        } catch (Exception $error) {
            Log::error("Failed to get admin dashboard stats.Error:" . $error);
            $errors[] = "Failed to get admin dashboard stats";
        }

        return new ServiceResponse($errors, $data);
    }
}
