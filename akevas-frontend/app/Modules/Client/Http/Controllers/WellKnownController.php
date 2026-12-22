<?php

namespace App\Modules\Client\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class WellKnownController extends Controller
{
    /**
     * Android App Links (/.well-known/assetlinks.json).
     */
    public function assetLinks(): JsonResponse
    {
        $packageName = (string) config('akevas.mobile.android_package', 'com.level.akevas');
        $fingerprints = config('akevas.mobile.android_sha256_fingerprints', []);
        if (!is_array($fingerprints)) {
            $fingerprints = [];
        }

        $payload = [
            [
                'relation' => ['delegate_permission/common.handle_all_urls'],
                'target' => [
                    'namespace' => 'android_app',
                    'package_name' => $packageName,
                    'sha256_cert_fingerprints' => array_values($fingerprints),
                ],
            ],
        ];

        return response()
            ->json($payload, 200, [
                'Content-Type' => 'application/json',
                'Cache-Control' => 'public, max-age=3600',
            ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * iOS Universal Links (/.well-known/apple-app-site-association).
     */
    public function appleAppSiteAssociation(): JsonResponse
    {
        $teamId = trim((string) config('akevas.mobile.ios_team_id', ''));
        $bundleId = trim((string) config('akevas.mobile.ios_bundle_id', 'com.level.akevas'));
        $appId = $teamId !== '' ? "{$teamId}.{$bundleId}" : $bundleId;

        $payload = [
            'applinks' => [
                'apps' => [],
                'details' => [
                    [
                        'appID' => $appId,
                        'appIDs' => [$appId],
                        'paths' => ['/shop/*', '/produit/*'],
                        'components' => [
                            ['/' => '/shop/*', 'comment' => 'Boutiques Akevas'],
                            ['/' => '/produit/*', 'comment' => 'Produits Akevas'],
                        ],
                    ],
                ],
            ],
        ];

        return response()
            ->json($payload, 200, [
                'Content-Type' => 'application/json',
                'Cache-Control' => 'public, max-age=3600',
            ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
