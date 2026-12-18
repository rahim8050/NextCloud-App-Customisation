<?php

declare(strict_types=1);

namespace OCA\FarmIntelligencePlatform\Tests\Unit\Service;

use OCA\FarmIntelligencePlatform\Service\DrfSchemaService;
use OCA\FarmIntelligencePlatform\Service\WeatherApiClientInterface;
use OCA\FarmIntelligencePlatform\Service\WeatherApiException;
use OCP\ICache;
use OCP\ICacheFactory;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

final class DrfSchemaServiceTest extends TestCase {
	public function testGetFarmSchemaSummaryUnwrapsNestedSchema(): void {
		$schema = $this->createSchema();
		$wrapped = ['schema' => $schema];

		$client = $this->createMock(WeatherApiClientInterface::class);
		$client->expects($this->once())
			->method('fetchSchema')
			->with('request-id')
			->willReturn($wrapped);

		$service = $this->createService($client);
		$result = $service->getFarmSchemaSummary('request-id');

		$this->assertArrayHasKey('schema', $result);
		$this->assertArrayHasKey('fields', $result['schema']);
		$this->assertArrayHasKey('name', $result['schema']['fields']);
		$this->assertTrue($result['schema']['fields']['name']['required']);
		$this->assertArrayHasKey('columns', $result['schema']);
		$this->assertContains('name', $result['schema']['columns']);
		$this->assertArrayHasKey('fieldsCreate', $result['schema']);
		$this->assertArrayHasKey('name', $result['schema']['fieldsCreate']);
		$this->assertArrayNotHasKey('id', $result['schema']['fieldsCreate']);
		$this->assertArrayHasKey('fieldsUpdate', $result['schema']);
		$this->assertArrayHasKey('name', $result['schema']['fieldsUpdate']);
		$this->assertSame('/api/v1/farms/', $result['schema']['operations']['list']['path']);
		$this->assertSame('GET', $result['schema']['operations']['list']['method']);
	}

	public function testGetFarmOperationResolvesEviOperations(): void {
		$schema = $this->createSchema();

		$client = $this->createMock(WeatherApiClientInterface::class);
		$client->expects($this->any())
			->method('fetchSchema')
			->with('request-id')
			->willReturn($schema);

		$service = $this->createService($client);

		$latest = $service->getFarmOperation('evi_latest', 'request-id');
		$this->assertSame('/api/v1/farms/{farm_id}/evi/latest/', $latest['path']);
		$this->assertSame('GET', $latest['method']);

		$farmState = $service->getFarmOperation('evi_farm_state', 'request-id');
		$this->assertSame('/api/v1/farms/{farm_id}/evi/farm-state/', $farmState['path']);
		$this->assertSame('GET', $farmState['method']);

		$latest = $service->getFarmOperation('l_rvi_latest', 'request-id');
		$this->assertSame('/api/v1/farms/{farm_id}/l_rvi/latest/', $latest['path']);
		$farmState = $service->getFarmOperation('l_rvi_farm_state', 'request-id');
		$this->assertSame('/api/v1/farms/{farm_id}/l_rvi/farm-state/', $farmState['path']);
		$latest = $service->getFarmOperation('nisar_smi_latest', 'request-id');
		$this->assertSame('/api/v1/farms/{farm_id}/nisar_smi/latest/', $latest['path']);
		$farmState = $service->getFarmOperation('nisar_smi_farm_state', 'request-id');
		$this->assertSame('/api/v1/farms/{farm_id}/nisar_smi/farm-state/', $farmState['path']);
		$decision = $service->getFarmOperation('farm_decision', 'request-id');
		$this->assertSame('/api/v1/farms/{farm_id}/decision/', $decision['path']);
		$this->assertSame('GET', $decision['method']);
	}

	public function testGetFarmOperationResolvesInsituOperations(): void {
		$schema = $this->createSchema();

		$client = $this->createMock(WeatherApiClientInterface::class);
		$client->expects($this->any())
			->method('fetchSchema')
			->with('request-id')
			->willReturn($schema);

		$service = $this->createService($client);

		$validation = $service->getFarmOperation('insitu_validation', 'request-id');
		$this->assertSame('/api/v1/farms/{farm_id}/insitu/validation/', $validation['path']);
		$this->assertSame('GET', $validation['method']);

		$moistureList = $service->getFarmOperation('insitu_moisture_samples_list', 'request-id');
		$this->assertSame('/api/v1/farms/{farm_id}/insitu/moisture-samples/', $moistureList['path']);
		$this->assertSame('GET', $moistureList['method']);

		$harvestCreate = $service->getFarmOperation('insitu_harvests_create', 'request-id');
		$this->assertSame('/api/v1/farms/{farm_id}/insitu/harvests/', $harvestCreate['path']);
		$this->assertSame('POST', $harvestCreate['method']);

		$biomassDelete = $service->getFarmOperation('insitu_biomass_delete', 'request-id');
		$this->assertSame('/api/v1/farms/{farm_id}/insitu/biomass/{observation_id}/', $biomassDelete['path']);
		$this->assertSame('DELETE', $biomassDelete['method']);

		$treeUpdate = $service->getFarmOperation('insitu_tree_surveys_update', 'request-id');
		$this->assertSame('/api/v1/farms/{farm_id}/insitu/tree-surveys/{sample_id}/', $treeUpdate['path']);
		$this->assertSame('PATCH', $treeUpdate['method']);

		// All 21 insitu keys resolve and appear in the summary.
		$summary = $service->getFarmSchemaSummary('request-id');
		$insituKeys = array_values(array_filter(
			array_keys($summary['schema']['operations']),
			static fn (string $key): bool => str_starts_with($key, 'insitu_'),
		));
		$this->assertCount(21, $insituKeys);
	}

	public function testGetFarmOperationResolvesWeatherSoilMoisture(): void {
		$schema = $this->createSchema();

		$client = $this->createMock(WeatherApiClientInterface::class);
		$client->expects($this->any())
			->method('fetchSchema')
			->with('request-id')
			->willReturn($schema);

		$service = $this->createService($client);

		$soilMoisture = $service->getFarmOperation('weather_soil_moisture', 'request-id');
		$this->assertSame('/api/v1/weather/soil-moisture/', $soilMoisture['path']);
		$this->assertSame('GET', $soilMoisture['method']);
		$this->assertSame('v1_weather_soil_moisture_retrieve', $soilMoisture['operationId']);
	}

	public function testGetFarmSchemaSummaryFallsBackToCreateRequestBody(): void {
		$schema = $this->createSchemaWithCreateBody();
		$schema['components']['schemas']['Farm'] = ['type' => 'object'];

		$client = $this->createMock(WeatherApiClientInterface::class);
		$client->expects($this->once())
			->method('fetchSchema')
			->with('request-id')
			->willReturn($schema);

		$service = $this->createService($client);
		$result = $service->getFarmSchemaSummary('request-id');

		$this->assertArrayHasKey('fields', $result['schema']);
		$this->assertArrayHasKey('name', $result['schema']['fields']);
		$this->assertTrue($result['schema']['fields']['name']['required']);
		$this->assertArrayHasKey('fieldsCreate', $result['schema']);
		$this->assertArrayHasKey('name', $result['schema']['fieldsCreate']);
	}

	public function testGetFarmSchemaSummaryUsesPaginatedListResponse(): void {
		$schema = $this->createSchemaWithPaginatedList();

		$client = $this->createMock(WeatherApiClientInterface::class);
		$client->expects($this->once())
			->method('fetchSchema')
			->with('request-id')
			->willReturn($schema);

		$service = $this->createService($client);
		$result = $service->getFarmSchemaSummary('request-id');

		$this->assertArrayHasKey('fields', $result['schema']);
		$this->assertArrayHasKey('name', $result['schema']['fields']);
		$this->assertArrayHasKey('columns', $result['schema']);
		$this->assertContains('name', $result['schema']['columns']);
	}

	public function testGetFarmSchemaSummaryThrowsOnMissingFields(): void {
		$schema = [
			'openapi' => '3.0.0',
			'paths' => [],
			'components' => ['schemas' => []],
		];

		$client = $this->createMock(WeatherApiClientInterface::class);
		$client->expects($this->once())
			->method('fetchSchema')
			->with('request-id')
			->willReturn($schema);

		$service = $this->createService($client);

		$this->expectException(WeatherApiException::class);
		$service->getFarmSchemaSummary('request-id');
	}

	public function testGetFarmSchemaSummaryUsesCachedSchemaWithoutFetching(): void {
		$schema = $this->createSchema();
		$cached = json_encode($schema, JSON_THROW_ON_ERROR);

		$client = $this->createMock(WeatherApiClientInterface::class);
		$client->expects($this->never())
			->method('fetchSchema');

		$cache = $this->createMock(ICache::class);
		$cache->expects($this->once())
			->method('get')
			->with('drf_openapi_schema_json_v5')
			->willReturn($cached);

		$service = $this->createServiceWithCache($client, $cache);
		$result = $service->getFarmSchemaSummary('request-id');

		$this->assertArrayHasKey('schema', $result);
		$this->assertArrayHasKey('fields', $result['schema']);
	}

	public function testGetFarmSchemaSummaryFetchesAndCachesOnMiss(): void {
		$schema = $this->createSchema();

		$client = $this->createMock(WeatherApiClientInterface::class);
		$client->expects($this->once())
			->method('fetchSchema')
			->with('request-id')
			->willReturn($schema);

		$cache = $this->createMock(ICache::class);
		$cache->expects($this->once())
			->method('get')
			->with('drf_openapi_schema_json_v5')
			->willReturn(null);
		$cache->expects($this->once())
			->method('set')
			->with(
				'drf_openapi_schema_json_v5',
				$this->isType('string'),
				3600,
			)
			->willReturn(true);

		$service = $this->createServiceWithCache($client, $cache);
		$service->getFarmSchemaSummary('request-id');
	}

	private function createService(WeatherApiClientInterface $client): DrfSchemaService {
		$cache = $this->createMock(ICache::class);
		$cache->method('get')->willReturn(null);
		$cache->method('set')->willReturn(true);

		return $this->createServiceWithCache($client, $cache);
	}

	private function createServiceWithCache(
		WeatherApiClientInterface $client,
		ICache $cache,
		?LoggerInterface $logger = null,
	): DrfSchemaService {
		$cacheFactory = $this->createMock(ICacheFactory::class);
		$cacheFactory->method('createDistributed')->willReturn($cache);

		$logger ??= $this->createMock(LoggerInterface::class);

		return new DrfSchemaService($client, $cacheFactory, $logger);
	}

	/**
	 * @return array<string, mixed>
	 */
	private function createSchema(): array {
		$farmWrite = [
			'type' => 'object',
			'properties' => [
				'id' => ['type' => 'integer', 'readOnly' => true],
				'name' => ['type' => 'string'],
			],
			'required' => ['name'],
		];

		return [
			'openapi' => '3.0.0',
			'components' => [
				'schemas' => [
					'Farm' => [
						'type' => 'object',
						'properties' => [
							'id' => ['type' => 'integer', 'readOnly' => true],
							'name' => ['type' => 'string'],
						],
						'required' => ['id', 'name'],
					],
					'FarmWrite' => $farmWrite,
				],
			],
			'paths' => [
				'/api/v1/farms/' => [
					'get' => [
						'operationId' => 'v1_farms_list',
						'responses' => [
							'200' => [
								'content' => [
									'application/json' => [
										'schema' => [
											'type' => 'object',
											'properties' => [
												'count' => ['type' => 'integer'],
												'results' => [
													'type' => 'array',
													'items' => [
														'$ref' => '#/components/schemas/Farm',
													],
												],
											],
										],
									],
								],
							],
						],
					],
					'post' => [
						'operationId' => 'v1_farms_create',
						'requestBody' => [
							'content' => [
								'application/json' => [
									'schema' => [
										'$ref' => '#/components/schemas/FarmWrite',
									],
								],
							],
						],
					],
				],
				'/api/v1/farms/{id}/' => [
					'get' => ['operationId' => 'v1_farms_retrieve'],
					'put' => [
						'operationId' => 'v1_farms_update',
						'requestBody' => [
							'content' => [
								'application/json' => [
									'schema' => [
										'$ref' => '#/components/schemas/FarmWrite',
									],
								],
							],
						],
					],
					'patch' => [
						'operationId' => 'v1_farms_partial_update',
						'requestBody' => [
							'content' => [
								'application/json' => [
									'schema' => [
										'$ref' => '#/components/schemas/FarmWrite',
									],
								],
							],
						],
					],
					'delete' => ['operationId' => 'v1_farms_destroy'],
				],
				'/api/v1/farms/{farm_id}/ndvi/latest' => [
					'get' => ['operationId' => 'v1_farms_ndvi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndvi/timeseries' => [
					'get' => ['operationId' => 'v1_farms_ndvi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndvi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_ndvi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndvi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_ndvi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/ndvi/refresh' => [
					'post' => ['operationId' => 'v1_farms_ndvi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/ndwi/latest/' => [
					'get' => ['operationId' => 'v1_farms_ndwi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndwi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_ndwi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndwi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_ndwi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndwi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_ndwi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/ndwi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_ndwi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/ndmi/latest/' => [
					'get' => ['operationId' => 'v1_farms_ndmi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndmi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_ndmi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndmi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_ndmi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndmi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_ndmi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/ndmi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_ndmi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/ndmi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_ndmi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndwi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_ndwi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/evi/latest/' => [
					'get' => ['operationId' => 'v1_farms_evi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/evi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_evi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/evi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_evi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/evi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_evi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/evi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_evi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/evi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_evi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/nisar_smi/latest/' => [
					'get' => ['operationId' => 'v1_farms_nisar_smi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/nisar_smi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_nisar_smi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/nisar_smi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_nisar_smi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/nisar_smi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_nisar_smi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/nisar_smi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_nisar_smi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/nisar_smi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_nisar_smi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/l_rvi/latest/' => [
					'get' => ['operationId' => 'v1_farms_l_rvi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/l_rvi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_l_rvi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/l_rvi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_l_rvi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/l_rvi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_l_rvi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/l_rvi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_l_rvi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/l_rvi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_l_rvi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndre/latest/' => [
					'get' => ['operationId' => 'v1_farms_ndre_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndre/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_ndre_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndre/raster.png' => [
					'get' => ['operationId' => 'v1_farms_ndre_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndre/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_ndre_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/ndre/refresh/' => [
					'post' => ['operationId' => 'v1_farms_ndre_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/ndre/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_ndre_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/biomass/latest/' => [
					'get' => ['operationId' => 'v1_farms_biomass_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/biomass/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_biomass_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/biomass/raster.png' => [
					'get' => ['operationId' => 'v1_farms_biomass_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/biomass/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_biomass_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/biomass/refresh/' => [
					'post' => ['operationId' => 'v1_farms_biomass_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/biomass/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_biomass_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/sif/latest/' => [
					'get' => ['operationId' => 'v1_farms_sif_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/sif/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_sif_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/sif/raster.png' => [
					'get' => ['operationId' => 'v1_farms_sif_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/sif/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_sif_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/decision/' => [
					'get' => ['operationId' => 'v1_farms_decision_retrieve'],
				],
				'/api/v1/farms/{farm_id}/forecast/' => [
					'get' => ['operationId' => 'v1_farms_forecast_retrieve'],
				],
				'/api/v1/farms/{farm_id}/rvi/latest/' => [
					'get' => ['operationId' => 'v1_farms_rvi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/rvi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_rvi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/rvi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_rvi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/rvi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_rvi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/rvi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_rvi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/rvi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_rvi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s1_smi/latest/' => [
					'get' => ['operationId' => 'v1_farms_s1_smi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s1_smi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_s1_smi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s1_smi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_s1_smi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s1_smi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_s1_smi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/s1_smi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_s1_smi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/s1_smi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_s1_smi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s3_lst/latest/' => [
					'get' => ['operationId' => 'v1_farms_s3_lst_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s3_lst/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_s3_lst_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s3_lst/raster.png' => [
					'get' => ['operationId' => 'v1_farms_s3_lst_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s3_lst/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_s3_lst_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/s3_lst/refresh/' => [
					'post' => ['operationId' => 'v1_farms_s3_lst_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/s3_lst/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_s3_lst_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/landsat_lst/latest/' => [
					'get' => ['operationId' => 'v1_farms_landsat_lst_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/landsat_lst/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_landsat_lst_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/landsat_lst/raster.png' => [
					'get' => ['operationId' => 'v1_farms_landsat_lst_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/landsat_lst/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_landsat_lst_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/landsat_lst/refresh/' => [
					'post' => ['operationId' => 'v1_farms_landsat_lst_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/landsat_lst/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_landsat_lst_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/iron_oxide/latest/' => [
					'get' => ['operationId' => 'v1_farms_iron_oxide_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/iron_oxide/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_iron_oxide_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/iron_oxide/raster.png' => [
					'get' => ['operationId' => 'v1_farms_iron_oxide_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/iron_oxide/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_iron_oxide_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/iron_oxide/refresh/' => [
					'post' => ['operationId' => 'v1_farms_iron_oxide_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/iron_oxide/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_iron_oxide_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/geotiff' => [
					'get' => ['operationId' => 'v1_farms_geotiff_retrieve'],
				],
				'/api/v1/farm-state/{farm_id}/' => [
					'get' => ['operationId' => 'v1_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/observations/' => [
					'get' => ['operationId' => 'v1_farms_observations_list'],
					'post' => ['operationId' => 'v1_farms_observations_create'],
				],
				'/api/v1/farms/{farm_id}/observations/{observation_id}/' => [
					'get' => ['operationId' => 'v1_farms_observations_retrieve'],
					'patch' => ['operationId' => 'v1_farms_observations_update'],
					'delete' => ['operationId' => 'v1_farms_observations_delete'],
				],
				'/api/v1/farms/{farm_id}/activities/' => [
					'get' => ['operationId' => 'v1_farms_activities_list'],
					'post' => ['operationId' => 'v1_farms_activities_create'],
				],
				'/api/v1/farms/{farm_id}/activities/{id}/' => [
					'get' => ['operationId' => 'v1_farms_activities_retrieve'],
					'put' => ['operationId' => 'v1_farms_activities_update'],
					'delete' => ['operationId' => 'v1_farms_activities_delete'],
				],
				'/api/v1/farms/{farm_id}/weather/current/' => [
					'get' => ['operationId' => 'v1_farms_weather_current_retrieve'],
				],
				'/api/v1/farms/{farm_id}/weather/hourly/' => [
					'get' => ['operationId' => 'v1_farms_weather_hourly_retrieve'],
				],
				'/api/v1/farms/{farm_id}/weather/daily/' => [
					'get' => ['operationId' => 'v1_farms_weather_daily_retrieve'],
				],
				'/api/v1/weather/soil-moisture/' => [
					'get' => ['operationId' => 'v1_weather_soil_moisture_retrieve'],
				],
				'/api/v1/ndvi/jobs/{id}/' => [
					'get' => ['operationId' => 'v1_ndvi_jobs_retrieve'],
				],
				'/api/v1/ndvi' => [
					'post' => ['operationId' => 'v1_ndvi_create'],
				],
				'/api/v1/ndvi/circuit-breaker/reset/' => [
					'post' => ['operationId' => 'v1_ndvi_circuit_breaker_reset_create'],
				],
				'/api/v1/ndvi/health/upstream/' => [
					'get' => ['operationId' => 'v1_ndvi_health_upstream_retrieve'],
				],
				'/api/v1/farms/{farm_id}/{index}/tiles/{z}/{x}/{y}.png' => [
					'get' => ['operationId' => 'v1_farms_tiles_.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/{index}/raster-dates' => [
					'get' => ['operationId' => 'v1_farms_raster_dates_retrieve'],
				],
				'/api/v1/farms/{farm_id}/insitu/validation/' => [
					'get' => ['operationId' => 'v1_farms_insitu_validation_report'],
				],
				'/api/v1/farms/{farm_id}/insitu/moisture-samples/' => [
					'get' => ['operationId' => 'v1_farms_insitu_moisture_samples_list'],
					'post' => ['operationId' => 'v1_farms_insitu_moisture_samples_create'],
				],
				'/api/v1/farms/{farm_id}/insitu/moisture-samples/{sample_id}/' => [
					'get' => ['operationId' => 'v1_farms_insitu_moisture_samples_retrieve'],
					'patch' => ['operationId' => 'v1_farms_insitu_moisture_samples_update'],
					'delete' => ['operationId' => 'v1_farms_insitu_moisture_samples_delete'],
				],
				'/api/v1/farms/{farm_id}/insitu/harvests/' => [
					'get' => ['operationId' => 'v1_farms_insitu_harvests_list'],
					'post' => ['operationId' => 'v1_farms_insitu_harvests_create'],
				],
				'/api/v1/farms/{farm_id}/insitu/harvests/{record_id}/' => [
					'get' => ['operationId' => 'v1_farms_insitu_harvests_retrieve'],
					'patch' => ['operationId' => 'v1_farms_insitu_harvests_update'],
					'delete' => ['operationId' => 'v1_farms_insitu_harvests_delete'],
				],
				'/api/v1/farms/{farm_id}/insitu/biomass/' => [
					'get' => ['operationId' => 'v1_farms_insitu_biomass_list'],
					'post' => ['operationId' => 'v1_farms_insitu_biomass_create'],
				],
				'/api/v1/farms/{farm_id}/insitu/biomass/{observation_id}/' => [
					'get' => ['operationId' => 'v1_farms_insitu_biomass_retrieve'],
					'patch' => ['operationId' => 'v1_farms_insitu_biomass_update'],
					'delete' => ['operationId' => 'v1_farms_insitu_biomass_delete'],
				],
				'/api/v1/farms/{farm_id}/insitu/tree-surveys/' => [
					'get' => ['operationId' => 'v1_farms_insitu_tree_surveys_list'],
					'post' => ['operationId' => 'v1_farms_insitu_tree_surveys_create'],
				],
				'/api/v1/farms/{farm_id}/insitu/tree-surveys/{sample_id}/' => [
					'get' => ['operationId' => 'v1_farms_insitu_tree_surveys_retrieve'],
					'patch' => ['operationId' => 'v1_farms_insitu_tree_surveys_update'],
					'delete' => ['operationId' => 'v1_farms_insitu_tree_surveys_delete'],
				],
			],
		];
	}

	/**
	 * @return array<string, mixed>
	 */
	private function createSchemaWithCreateBody(): array {
		$schema = $this->createSchema();
		$schema['components']['schemas']['FarmWrite'] = [
			'type' => 'object',
			'properties' => [
				'name' => ['type' => 'string'],
			],
			'required' => ['name'],
		];
		$schema['paths']['/api/v1/farms/']['post'] = [
			'operationId' => 'v1_farms_create',
			'requestBody' => [
				'content' => [
					'application/json' => [
						'schema' => [
							'$ref' => '#/components/schemas/FarmWrite',
						],
					],
				],
			],
		];

		return $schema;
	}

	/**
	 * @return array<string, mixed>
	 */
	private function createSchemaWithPaginatedList(): array {
		return [
			'openapi' => '3.0.0',
			'components' => [
				'schemas' => [],
			],
			'paths' => [
				'/api/v1/farms/' => [
					'get' => [
						'operationId' => 'v1_farms_list',
						'responses' => [
							'200' => [
								'content' => [
									'application/json' => [
										'schema' => [
											'type' => 'object',
											'properties' => [
												'results' => [
													'type' => 'object',
													'properties' => [
														'items' => [
															'type' => 'array',
															'items' => [
																'type' => 'object',
																'properties' => [
																	'id' => ['type' => 'integer'],
																	'name' => ['type' => 'string'],
																],
																'required' => ['id', 'name'],
															],
														],
													],
												],
											],
										],
									],
								],
							],
						],
					],
					'post' => ['operationId' => 'v1_farms_create'],
				],
				'/api/v1/farms/{id}/' => [
					'get' => ['operationId' => 'v1_farms_retrieve'],
					'put' => ['operationId' => 'v1_farms_update'],
					'patch' => ['operationId' => 'v1_farms_partial_update'],
					'delete' => ['operationId' => 'v1_farms_destroy'],
				],
				'/api/v1/farms/{farm_id}/ndvi/latest' => [
					'get' => ['operationId' => 'v1_farms_ndvi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndvi/timeseries' => [
					'get' => ['operationId' => 'v1_farms_ndvi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndvi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_ndvi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndvi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_ndvi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/ndvi/refresh' => [
					'post' => ['operationId' => 'v1_farms_ndvi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/ndwi/latest/' => [
					'get' => ['operationId' => 'v1_farms_ndwi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndwi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_ndwi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndwi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_ndwi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndwi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_ndwi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/ndwi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_ndwi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/ndmi/latest/' => [
					'get' => ['operationId' => 'v1_farms_ndmi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndmi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_ndmi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndmi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_ndmi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndmi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_ndmi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/ndmi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_ndmi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/ndmi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_ndmi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndwi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_ndwi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/evi/latest/' => [
					'get' => ['operationId' => 'v1_farms_evi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/evi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_evi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/evi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_evi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/evi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_evi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/evi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_evi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/evi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_evi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/nisar_smi/latest/' => [
					'get' => ['operationId' => 'v1_farms_nisar_smi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/nisar_smi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_nisar_smi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/nisar_smi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_nisar_smi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/nisar_smi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_nisar_smi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/nisar_smi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_nisar_smi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/nisar_smi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_nisar_smi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/l_rvi/latest/' => [
					'get' => ['operationId' => 'v1_farms_l_rvi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/l_rvi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_l_rvi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/l_rvi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_l_rvi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/l_rvi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_l_rvi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/l_rvi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_l_rvi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/l_rvi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_l_rvi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndre/latest/' => [
					'get' => ['operationId' => 'v1_farms_ndre_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndre/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_ndre_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndre/raster.png' => [
					'get' => ['operationId' => 'v1_farms_ndre_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/ndre/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_ndre_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/ndre/refresh/' => [
					'post' => ['operationId' => 'v1_farms_ndre_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/ndre/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_ndre_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/biomass/latest/' => [
					'get' => ['operationId' => 'v1_farms_biomass_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/biomass/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_biomass_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/biomass/raster.png' => [
					'get' => ['operationId' => 'v1_farms_biomass_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/biomass/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_biomass_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/biomass/refresh/' => [
					'post' => ['operationId' => 'v1_farms_biomass_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/biomass/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_biomass_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/sif/latest/' => [
					'get' => ['operationId' => 'v1_farms_sif_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/sif/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_sif_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/sif/raster.png' => [
					'get' => ['operationId' => 'v1_farms_sif_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/sif/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_sif_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/decision/' => [
					'get' => ['operationId' => 'v1_farms_decision_retrieve'],
				],
				'/api/v1/farms/{farm_id}/forecast/' => [
					'get' => ['operationId' => 'v1_farms_forecast_retrieve'],
				],
				'/api/v1/farms/{farm_id}/rvi/latest/' => [
					'get' => ['operationId' => 'v1_farms_rvi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/rvi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_rvi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/rvi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_rvi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/rvi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_rvi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/rvi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_rvi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/rvi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_rvi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s1_smi/latest/' => [
					'get' => ['operationId' => 'v1_farms_s1_smi_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s1_smi/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_s1_smi_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s1_smi/raster.png' => [
					'get' => ['operationId' => 'v1_farms_s1_smi_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s1_smi/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_s1_smi_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/s1_smi/refresh/' => [
					'post' => ['operationId' => 'v1_farms_s1_smi_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/s1_smi/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_s1_smi_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s3_lst/latest/' => [
					'get' => ['operationId' => 'v1_farms_s3_lst_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s3_lst/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_s3_lst_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s3_lst/raster.png' => [
					'get' => ['operationId' => 'v1_farms_s3_lst_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/s3_lst/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_s3_lst_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/s3_lst/refresh/' => [
					'post' => ['operationId' => 'v1_farms_s3_lst_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/s3_lst/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_s3_lst_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/landsat_lst/latest/' => [
					'get' => ['operationId' => 'v1_farms_landsat_lst_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/landsat_lst/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_landsat_lst_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/landsat_lst/raster.png' => [
					'get' => ['operationId' => 'v1_farms_landsat_lst_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/landsat_lst/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_landsat_lst_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/landsat_lst/refresh/' => [
					'post' => ['operationId' => 'v1_farms_landsat_lst_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/landsat_lst/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_landsat_lst_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/iron_oxide/latest/' => [
					'get' => ['operationId' => 'v1_farms_iron_oxide_latest_retrieve'],
				],
				'/api/v1/farms/{farm_id}/iron_oxide/timeseries/' => [
					'get' => ['operationId' => 'v1_farms_iron_oxide_timeseries_retrieve'],
				],
				'/api/v1/farms/{farm_id}/iron_oxide/raster.png' => [
					'get' => ['operationId' => 'v1_farms_iron_oxide_raster.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/iron_oxide/raster/queue' => [
					'post' => ['operationId' => 'v1_farms_iron_oxide_raster_queue_create'],
				],
				'/api/v1/farms/{farm_id}/iron_oxide/refresh/' => [
					'post' => ['operationId' => 'v1_farms_iron_oxide_refresh_create'],
				],
				'/api/v1/farms/{farm_id}/iron_oxide/farm-state/' => [
					'get' => ['operationId' => 'v1_farms_iron_oxide_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/geotiff' => [
					'get' => ['operationId' => 'v1_farms_geotiff_retrieve'],
				],
				'/api/v1/farm-state/{farm_id}/' => [
					'get' => ['operationId' => 'v1_farm_state_retrieve'],
				],
				'/api/v1/farms/{farm_id}/observations/' => [
					'get' => ['operationId' => 'v1_farms_observations_list'],
					'post' => ['operationId' => 'v1_farms_observations_create'],
				],
				'/api/v1/farms/{farm_id}/observations/{observation_id}/' => [
					'get' => ['operationId' => 'v1_farms_observations_retrieve'],
					'patch' => ['operationId' => 'v1_farms_observations_update'],
					'delete' => ['operationId' => 'v1_farms_observations_delete'],
				],
				'/api/v1/farms/{farm_id}/activities/' => [
					'get' => ['operationId' => 'v1_farms_activities_list'],
					'post' => ['operationId' => 'v1_farms_activities_create'],
				],
				'/api/v1/farms/{farm_id}/activities/{id}/' => [
					'get' => ['operationId' => 'v1_farms_activities_retrieve'],
					'put' => ['operationId' => 'v1_farms_activities_update'],
					'delete' => ['operationId' => 'v1_farms_activities_delete'],
				],
				'/api/v1/farms/{farm_id}/{index}/tiles/{z}/{x}/{y}.png' => [
					'get' => ['operationId' => 'v1_farms_tiles_.png_retrieve'],
				],
				'/api/v1/farms/{farm_id}/{index}/raster-dates' => [
					'get' => ['operationId' => 'v1_farms_raster_dates_retrieve'],
				],
				'/api/v1/farms/{farm_id}/weather/current/' => [
					'get' => ['operationId' => 'v1_farms_weather_current_retrieve'],
				],
				'/api/v1/farms/{farm_id}/weather/hourly/' => [
					'get' => ['operationId' => 'v1_farms_weather_hourly_retrieve'],
				],
				'/api/v1/farms/{farm_id}/weather/daily/' => [
					'get' => ['operationId' => 'v1_farms_weather_daily_retrieve'],
				],
				'/api/v1/ndvi/jobs/{id}/' => [
					'get' => ['operationId' => 'v1_ndvi_jobs_retrieve'],
				],
				'/api/v1/ndvi' => [
					'post' => ['operationId' => 'v1_ndvi_create'],
				],
				'/api/v1/ndvi/circuit-breaker/reset/' => [
					'post' => ['operationId' => 'v1_ndvi_circuit_breaker_reset_create'],
				],
				'/api/v1/ndvi/health/upstream/' => [
					'get' => ['operationId' => 'v1_ndvi_health_upstream_retrieve'],
				],
			],
		];
	}
}
