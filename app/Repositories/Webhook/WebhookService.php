<?php

namespace App\Repositories\Webhook;

use App\Enum\Webhook\Type;
use App\Models\Webhook;
use App\Repositories\Generation\GenerationRepository;
use App\Repositories\Generation\GenerationService;
use App\Repositories\ServiceResponse;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WebhookService
{

    public static function processWebhook(array $payload): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $type = Type::from($payload["type"]);

            switch ($type) {
                case Type::PING:
                    self::processPingWebhook($payload)->returnOrFail();
                    break;
                case Type::PROCESSING:
                    self::processProcessingWebhook($payload)->returnOrFail();
                    break;
                case Type::FAILED:
                    self::processFailedWebhook($payload)->returnOrFail();
                    break;
                case Type::SUCCEEDED:
                    self::processSucceededdWebhook($payload)->returnOrFail();
                    break;

                default:
                    break;
            }



            $data['success'] = true;
        } catch (Exception $error) {
            Log::error("Failed to process webhook.Error:" . $error);
            $errors[] = "Failed to process webhook";
        }

        return new ServiceResponse($errors, $data);
    }

    private static function processPingWebhook(array $payload): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $webhook = Webhook::firstOrCreate([
                [
                    "reference" => $payload["id"]
                ],
                [
                    "type" => Type::PING,
                    "payload" => $payload
                ]
            ]);

            $data['webhook'] = $webhook;
        } catch (Exception $error) {
            Log::error("Failed to process ping webhook.Error:" . $error);
            $errors[] = "Failed to process ping webhook";
        }

        return new ServiceResponse($errors, $data);
    }

    private static function processProcessingWebhook(array $payload): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $webhook = WebhookRepository::getWebhookByReference($payload["id"]);
            if ($webhook) {
                return new ServiceResponse($errors, ["webhook" => $webhook]);
            }

            $generation = GenerationRepository::getGenerationByProiderReferenceOrFail($payload["data"]["object"]["id"]);

            DB::beginTransaction();


            $webhook = Webhook::create([
                "generation_id" => $generation->id,
                "reference" => $payload["id"],
                "type" => Type::PROCESSING,
                "payload" => $payload
            ]);

            GenerationService::handleProcessingWebhook($generation)->returnOrFail();

            DB::commit();

            $data['webhook'] = $webhook;
        } catch (Exception $error) {
            DB::rollBack();
            Log::error("Failed to process processing webhook.Error:" . $error);
            $errors[] = "Failed to process processing webhook";
        }

        return new ServiceResponse($errors, $data);
    }

    private static function processFailedWebhook(array $payload): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $webhook = WebhookRepository::getWebhookByReference($payload["id"]);
            if ($webhook) {
                return new ServiceResponse($errors, ["webhook" => $webhook]);
            }

            $generation = GenerationRepository::getGenerationByProiderReferenceOrFail($payload["data"]["object"]["id"]);

            DB::beginTransaction();


            $webhook = Webhook::create([
                "generation_id" => $generation->id,
                "reference" => $payload["id"],
                "type" => Type::FAILED,
                "payload" => $payload
            ]);

            GenerationService::handleFailedWebhook($generation, $payload)->returnOrFail();

            DB::commit();

            $data['webhook'] = $webhook;
        } catch (Exception $error) {
            DB::rollBack();
            Log::error("Failed to process failed webhook.Error:" . $error);
            $errors[] = "Failed to process failed webhook";
        }

        return new ServiceResponse($errors, $data);
    }

    private static function processSucceededdWebhook(array $payload): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $webhook = WebhookRepository::getWebhookByReference($payload["id"]);
            if ($webhook) {
                return new ServiceResponse($errors, ["webhook" => $webhook]);
            }

            $generation = GenerationRepository::getGenerationByProiderReferenceOrFail($payload["data"]["object"]["id"]);

            DB::beginTransaction();


            $webhook = Webhook::create([
                "generation_id" => $generation->id,
                "reference" => $payload["id"],
                "type" => Type::SUCCEEDED,
                "payload" => $payload
            ]);

            GenerationService::handleSucceededdWebhook($generation, $payload)->returnOrFail();

            DB::commit();

            $data['webhook'] = $webhook;
        } catch (Exception $error) {
            DB::rollBack();
            Log::error("Failed to process succeededd webhook.Error:" . $error);
            $errors[] = "Failed to process succeededd webhook";
        }

        return new ServiceResponse($errors, $data);
    }
}
