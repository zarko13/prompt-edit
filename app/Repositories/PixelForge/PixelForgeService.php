<?php

namespace App\Repositories\PixelForge;

use App\DTO\PixelForge\PricesDto;
use App\Exceptions\PixelForgeException;
use App\Models\Generation;
use App\Repositories\ServiceResponse;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class PixelForgeService
{
    public static function getPrices(): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $result = PixelForgeClient::getPrices();
            if (!$result["success"]) {
                return new ServiceResponse(["Failed to get prices"], $data);
            }


            $data["prices"] = PricesDto::from($result["data"]);
        } catch (Exception $error) {
            Log::error("Failed to get prices.Error:" . $error);
            $errors[] = "Failed to get prices";
        }

        return new ServiceResponse($errors, $data);
    }

    public static function createGeneration(Generation $generation): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {
            $result = PixelForgeClient::createGeneration($generation);

            if (!$result["success"]) {
                $type = $result["data"]["error"]["type"] ?? null;
                $message = $result["data"]["error"]["message"] ?? null;
                if ($message && in_array($type, ["invalid_request_error", "api_error"])) {
                    throw new PixelForgeException($message);
                }

                return new ServiceResponse(["Failed to create generation"], $data);
            }

            $data["reference"] = $result["data"]["id"];
        } catch (PixelForgeException $error) {
            throw $error;
        } catch (Exception $error) {
            Log::error("Failed to create generation.Error:" . $error);
            $errors[] = "Failed to create generation";
        }

        return new ServiceResponse($errors, $data);
    }

    public static function getUsage(Carbon $fromDate, Carbon $toDate): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $result = PixelForgeClient::getUsage($fromDate, $toDate);
            if (!$result["success"]) {
                return new ServiceResponse(["Failed to get usage"], $data);
            }

            $data["usage"] = $result["data"];
        } catch (Exception $error) {
            Log::error("Failed to get usage.Error:" . $error);
            $errors[] = "Failed to get usage";
        }

        return new ServiceResponse($errors, $data);
    }
}
