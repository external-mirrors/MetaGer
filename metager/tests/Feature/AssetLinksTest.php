<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * /.well-known/assetlinks.json: which builds of the Android app a host vouches
 * for. The debug certificate's private key is public, so a production host that
 * trusts it would let a cloned app receive a real user's key on sign-in.
 */
class AssetLinksTest extends TestCase
{
    private const DEBUG_FINGERPRINT = "FA:C6:17:45:DC:09:03:78:6F:B9:ED:E6:2A:96:2B:39:9F:73:48:F0:BB:6F:89:9B:83:32:66:75:91:03:3B:9C";

    private const SNAPSHOT_PACKAGE = "de.metager.metagerapp.snapshot";

    /** @return array<string, list<string>> package name => trusted fingerprints */
    private function statements(string $host): array
    {
        $response = $this->get("https://{$host}/.well-known/assetlinks.json")->assertOk();

        return collect($response->json())
            ->mapWithKeys(fn (array $statement) => [
                $statement["target"]["package_name"] => $statement["target"]["sha256_cert_fingerprints"],
            ])
            ->all();
    }

    /** @return array<string, array{0: string}> */
    public static function productionHosts(): array
    {
        return [
            "metager.de" => ["metager.de"],
            "metager.org" => ["metager.org"],
        ];
    }

    #[DataProvider("productionHosts")]
    public function testProductionNeverVouchesForTheDebugCertificate(string $host): void
    {
        $this->app["env"] = "production";

        $statements = $this->statements($host);

        $this->assertArrayHasKey("de.metager.metagerapp", $statements);
        $this->assertArrayNotHasKey(self::SNAPSHOT_PACKAGE, $statements);
        $this->assertNotContains(self::DEBUG_FINGERPRINT, array_merge(...array_values($statements)));
    }

    /** Served by the production deployment since the staging one is gone. */
    public function testMetager3VouchesForDebugBuildsOnProduction(): void
    {
        $this->app["env"] = "production";

        $statements = $this->statements("metager3.de");

        $this->assertSame([self::DEBUG_FINGERPRINT], $statements[self::SNAPSHOT_PACKAGE]);
        foreach ($statements as $package => $fingerprints) {
            $this->assertContains(self::DEBUG_FINGERPRINT, $fingerprints, $package);
        }
    }

    public function testReviewAppsVouchForDebugBuilds(): void
    {
        $this->app["env"] = "development";

        $this->assertArrayHasKey(self::SNAPSHOT_PACKAGE, $this->statements("some-branch.review.metager.de"));
    }
}
