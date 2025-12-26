<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class DataParserController extends Controller
{
    public function fetch(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'url' => 'required|url|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Neplatná URL adresa',
            ], 422);
        }

        try {
            $url = $request->input('url');

            // Fetch data from URL with timeout
            // Note: withoutVerifying() ignores SSL certificate validation
            // This is acceptable for a developer tool that fetches data from various sources
            $response = Http::timeout(10)
                ->withoutVerifying()
                ->withHeaders([
                    'Accept' => 'application/json, application/xml, text/xml, */*',
                    'User-Agent' => 'DevTools/1.0',
                ])
                ->get($url);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Nepodařilo se načíst data z URL. HTTP Status: ' . $response->status(),
                ], 400);
            }

            $content = $response->body();
            $contentType = $response->header('Content-Type', '');

            // Detect content type
            $type = 'unknown';
            if (str_contains($contentType, 'json') || $this->isJson($content)) {
                $type = 'json';
            } elseif (str_contains($contentType, 'xml') || $this->isXml($content)) {
                $type = 'xml';
            }

            return response()->json([
                'success' => true,
                'data' => $content,
                'type' => $type,
                'contentType' => $contentType,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Chyba při načítání dat: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function isJson(string $string): bool
    {
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }

    private function isXml(string $string): bool
    {
        $prev = libxml_use_internal_errors(true);
        $result = simplexml_load_string($string) !== false;
        libxml_use_internal_errors($prev);
        return $result;
    }
}

