const assert = require('assert')
const ndvi = require('../../js/ndvi-latest.js')

const latestPayload = {
	status: 0,
	message: 'NDVI latest (cached)',
	data: {
		observation: {
			bucket_date: '2026-01-27',
			mean: 0.42,
			min: 0.2,
			max: 0.6,
			sample_count: 120,
			cloud_fraction: 0.15,
		},
		engine: 'stac',
		lookback_days: 14,
		max_cloud: 30,
		stale: false,
	},
}

const latestState = ndvi.reduceLatestState(undefined, { type: 'success', payload: latestPayload }, '2026-02-02')
assert.strictEqual(latestState.status, ndvi.NDVI_LATEST_STATE.fresh)
assert.strictEqual(latestState.vm.hasObservation, true)
assert.strictEqual(latestState.vm.date, '2026-01-27')
assert.strictEqual(latestState.vm.mean, 0.42)
assert.strictEqual(latestState.vm.cloudFraction, 0.15)
assert.strictEqual(latestState.vm.sampleCount, 120)
assert.strictEqual(latestState.vm.cached, true)
assert.strictEqual(latestState.vm.stale, false)

const latestModel = ndvi.buildLatestCardModel(latestState)
assert.ok(!JSON.stringify(latestModel).includes('No recent observation.'))
assert.ok(JSON.stringify(latestModel).includes('Mean'))

const timeseriesPayload = {
	status: 0,
	data: {
		observations: [
			{
				bucket_date: '2026-01-04',
				mean: '0.31',
				min: 0.2,
				max: 0.5,
				cloud_fraction: 0.1,
				sample_count: 50,
			},
			{
				date: '2026-01-18',
				mean: 0.44,
				min: 0.3,
				max: 0.6,
				cloud_fraction: 0.2,
				sampleCount: '80',
			},
		],
	},
}

const seriesState = ndvi.reduceTimeseriesState(
	undefined,
	{ type: 'success', payload: timeseriesPayload },
	'2026-01-01',
	'2026-01-30',
)
assert.strictEqual(seriesState.status, ndvi.NDVI_SERIES_STATE.has_data)
assert.ok(seriesState.vm.receivedCount >= 2)
assert.ok(seriesState.vm.shownCount >= 2)
const seriesModel = ndvi.buildTimeseriesCardModel(seriesState)
assert.ok(!JSON.stringify(seriesModel).includes('No observations for the selected range.'))
assert.ok(seriesModel.summary.includes('observations'))
assert.ok(seriesModel.summary.includes('Jan 1\u201330, 2026'))

const filteredState = ndvi.reduceTimeseriesState(
	undefined,
	{ type: 'success', payload: timeseriesPayload },
	'2025-12-01',
	'2025-12-31',
)
assert.strictEqual(filteredState.status, ndvi.NDVI_SERIES_STATE.no_data)
assert.strictEqual(filteredState.vm.filterWarning, true)
const filteredModel = ndvi.buildTimeseriesCardModel(filteredState)
assert.ok(filteredModel.summary.includes('observations'))
assert.ok(filteredModel.facts.some((fact) => String(fact.value).includes('total')))
assert.ok(
	filteredModel.facts.some(
		(fact) => String(fact.value)
			=== `API returned ${filteredState.vm.receivedCount} points but none matched range (check date parsing / inclusive end).`,
	),
)

const errorState = ndvi.reduceLatestState(undefined, {
	type: 'success',
	payload: { status: 1, message: 'failed' },
})
assert.strictEqual(errorState.status, ndvi.NDVI_LATEST_STATE.error)
const errorModel = ndvi.buildLatestCardModel(errorState)
assert.strictEqual(errorModel.showRetry, true)

const seriesErrorState = ndvi.reduceTimeseriesState(
	undefined,
	{ type: 'success', payload: { status: 1, message: 'fail' } },
	'2026-01-01',
	'2026-01-30',
)
assert.strictEqual(seriesErrorState.status, ndvi.NDVI_SERIES_STATE.error)
const seriesErrorModel = ndvi.buildTimeseriesCardModel(seriesErrorState)
assert.strictEqual(seriesErrorModel.showRetry, true)

assert.strictEqual(ndvi.parseDateOnly('not-a-date'), null)
assert.strictEqual(ndvi.formatNumber(0.123456), '0.123')
assert.strictEqual(ndvi.formatNumber(12345.6, 1), '12,345.6')
assert.strictEqual(ndvi.formatPercent(0.15), '15%')
assert.strictEqual(ndvi.formatCount(16384), '16,384')
assert.strictEqual(ndvi.formatDateWithWeekday('2026-01-27', '2026-02-02'), 'Tu 27 Jan')
assert.strictEqual(ndvi.formatDateWithWeekday('2025-12-31', '2026-02-02'), 'W 31 Dec 2025')
assert.strictEqual(ndvi.formatDateWithWeekday(null), '-')
assert.strictEqual(ndvi.formatDateWithWeekday('not-a-date'), 'not-a-date')
assert.strictEqual(ndvi.formatDateRangeLabel('2026-01-01', '2026-01-30'), 'Jan 1\u201330, 2026')

const statsPayload = {
	status: 0,
	data: {
		observations: [
			{ bucket_date: '2026-01-04', mean: 0.31 },
			{ date: '2026-01-18', mean: 0.44 },
		],
		stats: {
			mode: 0.31,
			mode_count: 1,
			sample_count: 2,
			unique_count: 2,
			multimodal: false,
			modes: [0.31],
			processing_ms: 0.4,
			source: 'rust',
		},
	},
}
const statsState = ndvi.reduceTimeseriesState(
	undefined,
	{ type: 'success', payload: statsPayload },
	'2026-01-01',
	'2026-01-30',
)
const statsModel = ndvi.buildTimeseriesCardModel(statsState)
assert.ok(statsModel.facts.some((fact) => fact.label === 'Mode' && fact.value === '0.31'))
assert.ok(statsModel.facts.some((fact) => fact.label === 'Mode count'))
assert.ok(statsModel.facts.some((fact) => fact.label === 'Sample count'))
assert.ok(statsModel.facts.some((fact) => fact.label === 'Multimodal' && fact.value === 'No'))
assert.ok(statsModel.facts.some((fact) => fact.label === 'Mode source' && fact.value === 'rust'))

const noStatsState = ndvi.reduceTimeseriesState(
	undefined,
	{ type: 'success', payload: timeseriesPayload },
	'2026-01-01',
	'2026-01-30',
)
const noStatsModel = ndvi.buildTimeseriesCardModel(noStatsState)
assert.ok(!noStatsModel.facts.some((fact) => fact.label === 'Mode'))

assert.strictEqual(ndvi.extractSampleModeStats(statsPayload).source, 'rust')
assert.strictEqual(ndvi.extractSampleModeStats(timeseriesPayload), null)
assert.strictEqual(ndvi.extractSampleModeStats(null), null)

const factList = ndvi.pushSampleModeStatsFacts([], {
	mode: null,
	mode_count: 3,
	sample_count: 10,
	multimodal: true,
	source: 'python',
})
assert.ok(!factList.some((fact) => fact.label === 'Mode'))
assert.ok(factList.some((fact) => fact.label === 'Mode count' && fact.value === '3'))
assert.ok(factList.some((fact) => fact.label === 'Multimodal' && fact.value === 'Yes'))
assert.ok(factList.some((fact) => fact.label === 'Mode source' && fact.value === 'python'))

// --- source / index_type passthrough + radar backfill fact ---

const radarPayload = {
	status: 0,
	data: {
		observations: [
			{
				bucket_date: '2026-01-04',
				mean: 0.31,
				index_type: 'NDVI',
				source: 'optical',
			},
			{
				bucket_date: '2026-01-18',
				mean: 1.0,
				index_type: 'RVI',
				source: 'radar_estimation',
			},
		],
	},
}
const radarState = ndvi.reduceTimeseriesState(
	undefined,
	{ type: 'success', payload: radarPayload },
	'2026-01-01',
	'2026-01-30',
)
assert.strictEqual(radarState.vm.points.length, 2)
assert.strictEqual(radarState.vm.points[0].source, 'optical')
assert.strictEqual(radarState.vm.points[0].indexType, 'NDVI')
assert.strictEqual(radarState.vm.points[1].source, 'radar_estimation')
assert.strictEqual(radarState.vm.points[1].indexType, 'RVI')

const radarModel = ndvi.buildTimeseriesCardModel(radarState)
const radarFact = radarModel.facts.find((fact) => fact.label === 'Radar backfill')
assert.ok(radarFact, 'expected Radar backfill fact')
assert.ok(String(radarFact.value).includes('1 of 2'))

// Optical-only series must not show the radar backfill fact.
const opticalModel = ndvi.buildTimeseriesCardModel(seriesState)
assert.ok(!opticalModel.facts.some((fact) => fact.label === 'Radar backfill'))
