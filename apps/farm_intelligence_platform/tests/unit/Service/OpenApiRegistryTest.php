<?php

declare(strict_types=1);

namespace OCA\FarmIntelligencePlatform\Tests\Unit\Service;

use OCA\FarmIntelligencePlatform\Service\DrfSchemaService;
use OCA\FarmIntelligencePlatform\Service\OpenApiRegistry;
use OCA\FarmIntelligencePlatform\Service\WeatherApiClientInterface;
use OCP\ICache;
use OCP\ICacheFactory;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

final class OpenApiRegistryTest extends TestCase {
	public function testAllBuildsOperationsFromLiveSchema(): void {
		$client = $this->createMock(WeatherApiClientInterface::class);
		$client->expects($this->once())
			->method('fetchSchema')
			->with('openapi-registry')
			->willReturn($this->createSchema());

		$registry = $this->createRegistry($client);
		$ops = $registry->all();

		$this->assertArrayHasKey('v1_farms_s1_smi_farm_state_retrieve', $ops);
		$op = $registry->get('v1_farms_s1_smi_farm_state_retrieve');
		$this->assertSame('GET', $op->method);
		$this->assertSame('/api/v1/farms/{farm_id}/s1_smi/farm-state/', $op->pathTemplate);
		$this->assertContains('application/json', $op->produces);
	}

	public function testGetThrowsForUnknownOperationId(): void {
		$client = $this->createMock(WeatherApiClientInterface::class);
		$client->method('fetchSchema')->willReturn($this->createSchema());

		$registry = $this->createRegistry($client);

		$this->expectException(\InvalidArgumentException::class);
		$this->expectExceptionMessage('Unknown operationId: does_not_exist');
		$registry->get('does_not_exist');
	}

	public function testLoadUsesCachedSchemaWithoutRefetch(): void {
		$client = $this->createMock(WeatherApiClientInterface::class);
		$client->expects($this->once())
			->method('fetchSchema')
			->with('openapi-registry')
			->willReturn($this->createSchema());

		$registry = $this->createRegistry($client);
		$registry->all();
		$registry->all();
		$registry->get('v1_farms_s1_smi_timeseries_retrieve');
	}

	public function testMissingPathsThrowsRuntimeException(): void {
		$client = $this->createMock(WeatherApiClientInterface::class);
		$client->method('fetchSchema')->willReturn(['openapi' => '3.0.3']);

		$registry = $this->createRegistry($client);

		$this->expectException(\RuntimeException::class);
		$this->expectExceptionMessage('Invalid OpenAPI schema: missing paths');
		$registry->all();
	}

	private function createRegistry(WeatherApiClientInterface $client): OpenApiRegistry {
		$cache = $this->createMock(ICache::class);
		$cache->method('get')->willReturn(null);
		$cacheFactory = $this->createMock(ICacheFactory::class);
		$cacheFactory->method('createDistributed')->willReturn($cache);
		$logger = $this->createMock(LoggerInterface::class);

		return new OpenApiRegistry(new DrfSchemaService($client, $cacheFactory, $logger));
	}

	/**
	 * @return array<string, mixed>
	 */
	private function createSchema(): array {
		return [
			'openapi' => '3.0.3',
			'paths' => [
				'/api/v1/farms/{farm_id}/s1_smi/farm-state/' => [
					'get' => [
						'operationId' => 'v1_farms_s1_smi_farm_state_retrieve',
						'responses' => [
							'200' => [
								'content' => [
									'application/json' => new \stdClass(),
								],
							],
						],
					],
				],
				'/api/v1/farms/{farm_id}/s1_smi/timeseries/' => [
					'get' => [
						'operationId' => 'v1_farms_s1_smi_timeseries_retrieve',
						'responses' => [
							'200' => [
								'content' => [
									'application/json' => new \stdClass(),
								],
							],
						],
					],
				],
			],
		];
	}
}
