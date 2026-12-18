<?php

return [
	'routes' => [
		[
			'name' => 'api#getWhoami',
			'url' => '/api/test/whoami',
			'verb' => 'GET',
		],
		[
			'name' => 'api#getIntegrationWhoami',
			'url' => '/api/v1/integration/whoami',
			'verb' => 'GET',
		],
		[
			'name' => 'settings#saveAdmin',
			'url' => '/settings/admin',
			'verb' => 'POST',
		],
		[
			'name' => 'adminConfig#generateCredentials',
			'url' => '/api/v1/admin/generate-credentials',
			'verb' => 'POST',
		],
		[
			'name' => 'adminConfig#rotateHmac',
			'url' => '/api/v1/admin/rotate-hmac',
			'verb' => 'POST',
		],
		[
			'name' => 'adminConfig#getConfig',
			'url' => '/api/v1/admin/config',
			'verb' => 'GET',
		],
		// Admin-only test connection (calls DRF token endpoint).
		[
			'name' => 'adminConfig#testConnection',
			'url' => '/api/v1/admin/test-connection',
			'verb' => 'POST',
		],
		[
			'name' => 'adminConfig#diagnostics',
			'url' => '/admin/diagnostics',
			'verb' => 'GET',
		],
		[
			'name' => 'adminConfig#previewPng',
			'url' => '/admin/preview.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getSchema',
			'url' => '/api/v1/admin/farms/schema',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#listFarms',
			'url' => '/api/v1/admin/farms/list',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#createFarm',
			'url' => '/api/v1/admin/farms/create',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#syncFarm',
			'url' => '/api/v1/admin/farms/sync',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getFarm',
			'url' => '/api/v1/admin/farms/{id}',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#updateFarm',
			'url' => '/api/v1/admin/farms/{id}',
			'verb' => 'PUT',
		],
		[
			'name' => 'adminFarms#patchFarm',
			'url' => '/api/v1/admin/farms/{id}',
			'verb' => 'PATCH',
		],
		[
			'name' => 'adminFarms#deleteFarm',
			'url' => '/api/v1/admin/farms/{id}',
			'verb' => 'DELETE',
		],
		[
			'name' => 'adminFarms#getNdviLatest',
			'url' => '/api/v1/admin/farms/{farmId}/ndvi/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdviTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/ndvi/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdviRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/ndvi/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueNdviRaster',
			'url' => '/api/v1/admin/farms/{farmId}/ndvi/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshNdvi',
			'url' => '/api/v1/admin/farms/{farmId}/ndvi/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getWeatherCurrent',
			'url' => '/api/v1/admin/farms/{farmId}/weather/current',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getWeatherHourly',
			'url' => '/api/v1/admin/farms/{farmId}/weather/hourly',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getWeatherDaily',
			'url' => '/api/v1/admin/farms/{farmId}/weather/daily',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getWeatherSoilMoisture',
			'url' => '/api/v1/admin/farms/{farmId}/weather/soil-moisture',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdwiLatest',
			'url' => '/api/v1/admin/farms/{farmId}/ndwi/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdwiTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/ndwi/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdwiRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/ndwi/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueNdwiRaster',
			'url' => '/api/v1/admin/farms/{farmId}/ndwi/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshNdwi',
			'url' => '/api/v1/admin/farms/{farmId}/ndwi/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getNdwiFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/ndwi/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdmiLatest',
			'url' => '/api/v1/admin/farms/{farmId}/ndmi/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdmiTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/ndmi/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdmiRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/ndmi/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueNdmiRaster',
			'url' => '/api/v1/admin/farms/{farmId}/ndmi/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshNdmi',
			'url' => '/api/v1/admin/farms/{farmId}/ndmi/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getNdmiFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/ndmi/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getRviLatest',
			'url' => '/api/v1/admin/farms/{farmId}/rvi/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getRviTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/rvi/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getRviRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/rvi/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueRviRaster',
			'url' => '/api/v1/admin/farms/{farmId}/rvi/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshRvi',
			'url' => '/api/v1/admin/farms/{farmId}/rvi/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getRviFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/rvi/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getRviRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/rvi/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getRviRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/rvi/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getRviGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/rvi/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getRviGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/rvi/geotiff-style',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getS1SmiLatest',
			'url' => '/api/v1/admin/farms/{farmId}/s1_smi/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getS1SmiTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/s1_smi/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getS1SmiRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/s1_smi/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueS1SmiRaster',
			'url' => '/api/v1/admin/farms/{farmId}/s1_smi/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshS1Smi',
			'url' => '/api/v1/admin/farms/{farmId}/s1_smi/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getS1SmiFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/s1_smi/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getS1SmiRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/s1_smi/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getS1SmiRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/s1_smi/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getS1SmiGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/s1_smi/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getS1SmiGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/s1_smi/geotiff-style',
			'verb' => 'GET',
		],
		// S3_LST endpoints
		[
			'name' => 'adminFarms#getS3LstLatest',
			'url' => '/api/v1/admin/farms/{farmId}/s3_lst/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getS3LstTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/s3_lst/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getS3LstRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/s3_lst/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueS3LstRaster',
			'url' => '/api/v1/admin/farms/{farmId}/s3_lst/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshS3Lst',
			'url' => '/api/v1/admin/farms/{farmId}/s3_lst/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getS3LstFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/s3_lst/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getS3LstRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/s3_lst/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getS3LstRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/s3_lst/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getS3LstGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/s3_lst/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getS3LstGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/s3_lst/geotiff-style',
			'verb' => 'GET',
		],
		// LANDSAT_LST endpoints
		[
			'name' => 'adminFarms#getLandsatLstLatest',
			'url' => '/api/v1/admin/farms/{farmId}/landsat_lst/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getLandsatLstTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/landsat_lst/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getLandsatLstRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/landsat_lst/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueLandsatLstRaster',
			'url' => '/api/v1/admin/farms/{farmId}/landsat_lst/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshLandsatLst',
			'url' => '/api/v1/admin/farms/{farmId}/landsat_lst/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getLandsatLstFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/landsat_lst/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getLandsatLstRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/landsat_lst/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getLandsatLstRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/landsat_lst/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getLandsatLstGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/landsat_lst/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getLandsatLstGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/landsat_lst/geotiff-style',
			'verb' => 'GET',
		],
		// IRON_OXIDE endpoints
		[
			'name' => 'adminFarms#getIronOxideLatest',
			'url' => '/api/v1/admin/farms/{farmId}/iron_oxide/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getIronOxideTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/iron_oxide/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getIronOxideRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/iron_oxide/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueIronOxideRaster',
			'url' => '/api/v1/admin/farms/{farmId}/iron_oxide/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshIronOxide',
			'url' => '/api/v1/admin/farms/{farmId}/iron_oxide/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getIronOxideFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/iron_oxide/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getIronOxideRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/iron_oxide/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getIronOxideRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/iron_oxide/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getIronOxideGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/iron_oxide/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getIronOxideGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/iron_oxide/geotiff-style',
			'verb' => 'GET',
		],
		// EVI endpoints
		[
			'name' => 'adminFarms#getEviLatest',
			'url' => '/api/v1/admin/farms/{farmId}/evi/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getEviTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/evi/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getEviRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/evi/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueEviRaster',
			'url' => '/api/v1/admin/farms/{farmId}/evi/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshEvi',
			'url' => '/api/v1/admin/farms/{farmId}/evi/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getEviFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/evi/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getEviRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/evi/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getEviRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/evi/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getEviGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/evi/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getEviGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/evi/geotiff-style',
			'verb' => 'GET',
		],
		// L_RVI endpoints
		[
			'name' => 'adminFarms#getLRviLatest',
			'url' => '/api/v1/admin/farms/{farmId}/l_rvi/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getLRviTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/l_rvi/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getLRviRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/l_rvi/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueLRviRaster',
			'url' => '/api/v1/admin/farms/{farmId}/l_rvi/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshLRvi',
			'url' => '/api/v1/admin/farms/{farmId}/l_rvi/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getLRviFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/l_rvi/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getLRviRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/l_rvi/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getLRviRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/l_rvi/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getLRviGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/l_rvi/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getLRviGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/l_rvi/geotiff-style',
			'verb' => 'GET',
		],

		// NISAR_SMI endpoints
		[
			'name' => 'adminFarms#getNisarSmiLatest',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_smi/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNisarSmiTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_smi/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNisarSmiRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_smi/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueNisarSmiRaster',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_smi/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshNisarSmi',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_smi/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getNisarSmiFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_smi/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNisarSmiRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_smi/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNisarSmiRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_smi/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNisarSmiGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_smi/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNisarSmiGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_smi/geotiff-style',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNisarFloodLatest',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_flood/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNisarFloodTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_flood/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNisarFloodRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_flood/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueNisarFloodRaster',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_flood/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshNisarFlood',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_flood/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getNisarFloodFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_flood/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNisarFloodRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_flood/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNisarFloodRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_flood/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNisarFloodGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_flood/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNisarFloodGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/nisar_flood/geotiff-style',
			'verb' => 'GET',
		],

		// NDRE endpoints
		[
			'name' => 'adminFarms#getNdreLatest',
			'url' => '/api/v1/admin/farms/{farmId}/ndre/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdreTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/ndre/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdreRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/ndre/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueNdreRaster',
			'url' => '/api/v1/admin/farms/{farmId}/ndre/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshNdre',
			'url' => '/api/v1/admin/farms/{farmId}/ndre/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getNdreFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/ndre/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdreRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/ndre/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdreRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/ndre/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdreGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/ndre/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdreGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/ndre/geotiff-style',
			'verb' => 'GET',
		],

		// Biomass endpoints
		[
			'name' => 'adminFarms#getBiomassLatest',
			'url' => '/api/v1/admin/farms/{farmId}/biomass/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getBiomassTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/biomass/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getBiomassRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/biomass/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueBiomassRaster',
			'url' => '/api/v1/admin/farms/{farmId}/biomass/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#refreshBiomass',
			'url' => '/api/v1/admin/farms/{farmId}/biomass/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getBiomassFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/biomass/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getBiomassRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/biomass/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getBiomassRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/biomass/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getBiomassGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/biomass/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getBiomassGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/biomass/geotiff-style',
			'verb' => 'GET',
		],

		// SIF endpoints
		[
			'name' => 'adminFarms#getSifLatest',
			'url' => '/api/v1/admin/farms/{farmId}/sif/latest',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getSifTimeseries',
			'url' => '/api/v1/admin/farms/{farmId}/sif/timeseries',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getSifRasterPng',
			'url' => '/api/v1/admin/farms/{farmId}/sif/raster.png',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#queueSifRaster',
			'url' => '/api/v1/admin/farms/{farmId}/sif/raster/queue',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getSifRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/sif/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getSifRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/sif/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getSifGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/sif/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getSifGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/sif/geotiff-style',
			'verb' => 'GET',
		],

		// Decision engine endpoints
		[
			'name' => 'adminFarms#getFarmDecision',
			'url' => '/api/v1/admin/farms/{farmId}/decision',
			'verb' => 'GET',
		],
		// Crop health forecast endpoint
		[
			'name' => 'adminFarms#getFarmForecast',
			'url' => '/api/v1/admin/farms/{farmId}/forecast',
			'verb' => 'GET',
		],

		[
			'name' => 'adminFarms#getNdviRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/ndvi/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdwiRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/ndwi/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdmiRasterTile',
			'url' => '/api/v1/admin/farms/{farmId}/ndmi/tiles',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdviRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/ndvi/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdviGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/ndvi/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdviGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/ndvi/geotiff-style',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdwiRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/ndwi/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdwiGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/ndwi/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdwiGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/ndwi/geotiff-style',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdmiRasterDates',
			'url' => '/api/v1/admin/farms/{farmId}/ndmi/raster-dates',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdmiGeotiff',
			'url' => '/api/v1/admin/farms/{farmId}/ndmi/geotiff',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getNdmiGeotiffStyle',
			'url' => '/api/v1/admin/farms/{farmId}/ndmi/geotiff-style',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#getFarmState',
			'url' => '/api/v1/admin/farms/{farmId}/state',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#listFarmObservations',
			'url' => '/api/v1/admin/farms/{farmId}/observations',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#createFarmObservation',
			'url' => '/api/v1/admin/farms/{farmId}/observations',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getFarmObservation',
			'url' => '/api/v1/admin/farms/{farmId}/observations/{observationId}',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#patchFarmObservation',
			'url' => '/api/v1/admin/farms/{farmId}/observations/{observationId}',
			'verb' => 'PATCH',
		],
		[
			'name' => 'adminFarms#deleteFarmObservation',
			'url' => '/api/v1/admin/farms/{farmId}/observations/{observationId}',
			'verb' => 'DELETE',
		],
		[
			'name' => 'adminFarms#listFarmActivities',
			'url' => '/api/v1/admin/farms/{farmId}/activities',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#createFarmActivity',
			'url' => '/api/v1/admin/farms/{farmId}/activities',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getFarmActivity',
			'url' => '/api/v1/admin/farms/{farmId}/activities/{activityId}',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#patchFarmActivity',
			'url' => '/api/v1/admin/farms/{farmId}/activities/{activityId}',
			'verb' => 'PATCH',
		],
		[
			'name' => 'adminFarms#deleteFarmActivity',
			'url' => '/api/v1/admin/farms/{farmId}/activities/{activityId}',
			'verb' => 'DELETE',
		],
		// NDVI utility endpoints
		[
			'name' => 'adminFarms#getNdviJobStatus',
			'url' => '/api/v1/admin/ndvi/jobs/{jobId}',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#ndviIngest',
			'url' => '/api/v1/admin/ndvi/ingest',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#resetNdviCircuitBreaker',
			'url' => '/api/v1/admin/ndvi/circuit-breaker/reset',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getNdviUpstreamHealth',
			'url' => '/api/v1/admin/ndvi/health/upstream',
			'verb' => 'GET',
		],
		// Activity endpoints
		[
			'name' => 'adminActivities#getSchema',
			'url' => '/api/v1/activities/schema',
			'verb' => 'GET',
		],
		[
			'name' => 'adminActivities#listActivities',
			'url' => '/api/v1/activities/list',
			'verb' => 'POST',
		],
		[
			'name' => 'adminActivities#createActivity',
			'url' => '/api/v1/activities/create',
			'verb' => 'POST',
		],
		[
			'name' => 'adminActivities#getActivity',
			'url' => '/api/v1/activities/{id}',
			'verb' => 'GET',
		],
		[
			'name' => 'adminActivities#updateActivity',
			'url' => '/api/v1/activities/{id}',
			'verb' => 'PUT',
		],
		[
			'name' => 'adminActivities#patchActivity',
			'url' => '/api/v1/activities/{id}',
			'verb' => 'PATCH',
		],
		[
			'name' => 'adminActivities#deleteActivity',
			'url' => '/api/v1/activities/{id}',
			'verb' => 'DELETE',
		],
		// Radio endpoints
		[
			'name' => 'adminRadio#listProviders',
			'url' => '/api/v1/admin/radio/providers',
			'verb' => 'GET',
		],
		[
			'name' => 'adminRadio#listStations',
			'url' => '/api/v1/admin/radio/stations',
			'verb' => 'GET',
		],
		[
			'name' => 'adminRadio#getStation',
			'url' => '/api/v1/admin/radio/stations/{stationId}',
			'verb' => 'GET',
		],
		[
			'name' => 'adminRadio#getStreamUrl',
			'url' => '/api/v1/admin/radio/stations/{stationId}/stream',
			'verb' => 'GET',
		],
		[
			'name' => 'adminRadio#getStationNowPlaying',
			'url' => '/api/v1/admin/radio/stations/{stationId}/now-playing',
			'verb' => 'GET',
		],
		[
			'name' => 'adminRadio#getStationAnalytics',
			'url' => '/api/v1/admin/radio/stations/{stationId}/analytics',
			'verb' => 'GET',
		],
		[
			'name' => 'adminRadio#getStationHealthHistory',
			'url' => '/api/v1/admin/radio/stations/{stationId}/health',
			'verb' => 'GET',
		],
		[
			'name' => 'adminRadio#getRadioHealth',
			'url' => '/api/v1/admin/radio/health',
			'verb' => 'GET',
		],
		[
			'name' => 'adminRadio#getCurrentEmergency',
			'url' => '/api/v1/admin/radio/emergency/current',
			'verb' => 'GET',
		],
		[
			'name' => 'adminRadio#getEmergencyHistory',
			'url' => '/api/v1/admin/radio/emergency/history',
			'verb' => 'GET',
		],
		[
			'name' => 'adminRadio#createEmergency',
			'url' => '/api/v1/admin/radio/emergency',
			'verb' => 'POST',
		],
		[
			'name' => 'adminRadio#updateEmergency',
			'url' => '/api/v1/admin/radio/emergency/{pk}',
			'verb' => 'PATCH',
		],
		[
			'name' => 'adminRadio#deleteEmergency',
			'url' => '/api/v1/admin/radio/emergency/{pk}',
			'verb' => 'DELETE',
		],
		[
			'name' => 'adminRadio#synthesizeTts',
			'url' => '/api/v1/admin/radio/tts',
			'verb' => 'POST',
		],
		// Radio user endpoints (authenticated, non-admin)
		[
			'name' => 'radioUser#listFavorites',
			'url' => '/api/v1/radio/favorites',
			'verb' => 'GET',
		],
		[
			'name' => 'radioUser#addFavorite',
			'url' => '/api/v1/radio/favorites',
			'verb' => 'POST',
		],
		[
			'name' => 'radioUser#removeFavorite',
			'url' => '/api/v1/radio/favorites/{stationId}',
			'verb' => 'DELETE',
		],
		[
			'name' => 'radioUser#listHistory',
			'url' => '/api/v1/radio/history',
			'verb' => 'GET',
		],
		[
			'name' => 'radioUser#getRecentHistory',
			'url' => '/api/v1/radio/history/recent',
			'verb' => 'GET',
		],
		[
			'name' => 'radioUser#stopSession',
			'url' => '/api/v1/radio/history/{sessionId}/stop',
			'verb' => 'POST',
		],
		[
			'name' => 'radioUser#getSignedStream',
			'url' => '/api/v1/radio/stations/{stationId}/stream/signed',
			'verb' => 'GET',
		],
		// Admin API keys endpoints
		[
			'name' => 'adminApiKeys#listKeys',
			'url' => '/api/v1/admin/keys',
			'verb' => 'GET',
		],
		[
			'name' => 'adminApiKeys#createKey',
			'url' => '/api/v1/admin/keys',
			'verb' => 'POST',
		],
		[
			'name' => 'adminApiKeys#revokeKey',
			'url' => '/api/v1/admin/keys/{pk}',
			'verb' => 'DELETE',
		],
		[
			'name' => 'adminApiKeys#rotateKey',
			'url' => '/api/v1/admin/keys/{pk}/rotate',
			'verb' => 'POST',
		],
		// Podcasts endpoints
		[
			'name' => 'podcasts#list',
			'url' => '/api/v1/podcasts',
			'verb' => 'GET',
		],
		[
			'name' => 'podcasts#get',
			'url' => '/api/v1/podcasts/{podcastId}',
			'verb' => 'GET',
		],
		[
			'name' => 'podcasts#listEpisodes',
			'url' => '/api/v1/podcasts/{podcastId}/episodes',
			'verb' => 'GET',
		],
		[
			'name' => 'podcasts#refresh',
			'url' => '/api/v1/podcasts/{podcastId}/refresh',
			'verb' => 'POST',
		],
		[
			'name' => 'podcasts#getStreamUrl',
			'url' => '/api/v1/podcasts/episodes/{episodeId}/stream',
			'verb' => 'GET',
		],
		// User alerts endpoints
		[
			'name' => 'userAlerts#listSubscriptions',
			'url' => '/api/v1/alerts/subscriptions',
			'verb' => 'GET',
		],
		[
			'name' => 'userAlerts#createSubscription',
			'url' => '/api/v1/alerts/subscriptions',
			'verb' => 'POST',
		],
		[
			'name' => 'userAlerts#getSubscription',
			'url' => '/api/v1/alerts/subscriptions/{subId}',
			'verb' => 'GET',
		],
		[
			'name' => 'userAlerts#updateSubscription',
			'url' => '/api/v1/alerts/subscriptions/{subId}',
			'verb' => 'PATCH',
		],
		[
			'name' => 'userAlerts#deleteSubscription',
			'url' => '/api/v1/alerts/subscriptions/{subId}',
			'verb' => 'DELETE',
		],
		[
			'name' => 'userAlerts#listAlerts',
			'url' => '/api/v1/alerts/alerts',
			'verb' => 'GET',
		],
		[
			'name' => 'userAlerts#getAlert',
			'url' => '/api/v1/alerts/alerts/{alertId}',
			'verb' => 'GET',
		],
		// Admin alerts endpoints
		[
			'name' => 'adminAlerts#broadcast',
			'url' => '/api/v1/admin/alerts/broadcast',
			'verb' => 'POST',
		],
		// Activities health endpoint
		[
			'name' => 'adminActivities#getHealth',
			'url' => '/api/v1/admin/activities/health',
			'verb' => 'GET',
		],

		// In-Situ endpoints
		[
			'name' => 'adminFarms#getInsituSummary',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/summary',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#uploadInsituPhoto',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/photos/upload',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#bulkInsituSamples',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/{type}/bulk',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getInsituValidation',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/validation',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#listInsituMoistureSamples',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/moisture-samples',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#createInsituMoistureSample',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/moisture-samples',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getInsituMoistureSample',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/moisture-samples/{sampleId}',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#updateInsituMoistureSample',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/moisture-samples/{sampleId}',
			'verb' => 'PATCH',
		],
		[
			'name' => 'adminFarms#deleteInsituMoistureSample',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/moisture-samples/{sampleId}',
			'verb' => 'DELETE',
		],
		[
			'name' => 'adminFarms#listInsituHarvests',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/harvests',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#createInsituHarvest',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/harvests',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getInsituHarvest',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/harvests/{recordId}',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#updateInsituHarvest',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/harvests/{recordId}',
			'verb' => 'PATCH',
		],
		[
			'name' => 'adminFarms#deleteInsituHarvest',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/harvests/{recordId}',
			'verb' => 'DELETE',
		],
		[
			'name' => 'adminFarms#listInsituBiomassObs',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/biomass',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#createInsituBiomassObs',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/biomass',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getInsituBiomassObs',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/biomass/{observationId}',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#updateInsituBiomassObs',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/biomass/{observationId}',
			'verb' => 'PATCH',
		],
		[
			'name' => 'adminFarms#deleteInsituBiomassObs',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/biomass/{observationId}',
			'verb' => 'DELETE',
		],
		[
			'name' => 'adminFarms#listInsituTreeSurveys',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/tree-surveys',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#createInsituTreeSurvey',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/tree-surveys',
			'verb' => 'POST',
		],
		[
			'name' => 'adminFarms#getInsituTreeSurvey',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/tree-surveys/{sampleId}',
			'verb' => 'GET',
		],
		[
			'name' => 'adminFarms#updateInsituTreeSurvey',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/tree-surveys/{sampleId}',
			'verb' => 'PATCH',
		],
		[
			'name' => 'adminFarms#deleteInsituTreeSurvey',
			'url' => '/api/v1/admin/farms/{farmId}/insitu/tree-surveys/{sampleId}',
			'verb' => 'DELETE',
		],

	],
	'ocs' => [
		[
			'name' => 'ocs_api#getIntegrationWhoami',
			'url' => '/api/v1/integration/whoami',
			'verb' => 'GET',
		],
		
	],
];
