@extends('layouts.app')

@section('content')
    <div x-data="{...rekapData(@js($loggerOptions->map(fn ($logger) => [
        'id' => (string) $logger->id_logger,
        'name' => $logger->nama_pos ?: $logger->id_logger,
        'instansi_id' => $logger->instansi_id === null ? null : (string) $logger->instansi_id,
        'instansi_name' => $logger->instansi?->nama ?: 'Tanpa Project',
    ])->values())), ...csvUpload()}" class="space-y-4">
<div class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200 px-6 py-4">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
                <div class="flex-1 min-w-0">
                    <label class="block text-sm font-semibold text-slate-900 mb-2">Rentang Tanggal</label>
                    <div class="relative w-full" id="rkpWrap">
                        <input type="text" id="rkpRangeText"
                            class="w-full h-11 calendar-input text-sm rounded-lg pr-10 border border-slate-300 focus:outline-none focus:ring-4 focus:ring-blue-200 focus:border-blue-700 text-slate-700"
                            placeholder="YYYY-MM-DD - YYYY-MM-DD" autocomplete="off" readonly />
                        <button type="button" id="rkpBtn"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </button>
<div id="rkpPanel"
                            class="fixed w-[calc(100vw-32px)] max-w-[640px] rounded-xl border border-slate-200 bg-white shadow-lg p-4 z-[9999] hidden">
<div class="flex items-center gap-3">
                                <div class="flex-1">
                                    <div id="rkpStartBox"
                                        class="h-9 rounded-lg border border-slate-200 bg-white flex items-center justify-center text-sm text-slate-700">
                                    </div>
                                </div>
                                <div class="w-8 flex items-center justify-center text-slate-400">→</div>
                                <div class="flex-1">
                                    <div id="rkpEndBox"
                                        class="h-9 rounded-lg border border-slate-200 bg-white flex items-center justify-center text-sm text-slate-700">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-2 text-center text-xs text-slate-600">
                                <span id="rkpDays">0 hari</span>
                            </div>
<div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="rounded-xl border border-slate-200 p-3">
                                    <div class="flex items-center justify-between">
                                        <button type="button" id="rkpPrev"
                                            class="h-8 w-8 rounded-lg border border-slate-200 hover:bg-slate-50 flex items-center justify-center">‹</button>
                                        <div class="flex items-center gap-2">
                                            <div class="relative">
                                                <button type="button" id="rkpMonthBtnL"
                                                    class="h-7 rounded-full bg-slate-100 px-3 text-xs font-semibold text-slate-700 inline-flex items-center gap-2 hover:bg-slate-200">
                                                    <span id="rkpMonthLabelL"></span>
                                                    <svg width="12" height="12" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                </button>
                                                <div id="rkpMonthMenuL"
                                                    class="absolute left-0 mt-1 w-36 rounded-xl border border-slate-200 bg-white shadow-lg p-1 hidden z-50 max-h-48 overflow-auto">
                                                    <div id="rkpMonthItemsL" class="text-sm"></div>
                                                </div>
                                            </div>
                                            <div class="relative">
                                                <button type="button" id="rkpYearBtnL"
                                                    class="h-7 rounded-full bg-slate-100 px-3 text-xs font-semibold text-slate-700 inline-flex items-center gap-2 hover:bg-slate-200">
                                                    <span id="rkpYearLabelL"></span>
                                                    <svg width="12" height="12" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                </button>
                                                <div id="rkpYearMenuL"
                                                    class="absolute left-0 mt-1 w-24 rounded-xl border border-slate-200 bg-white shadow-lg p-1 hidden z-50 max-h-48 overflow-auto">
                                                    <div id="rkpYearItemsL" class="text-sm"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="w-8"></div>
                                    </div>
                                    <div class="mt-3 grid grid-cols-7 gap-1 text-xs text-slate-500">
                                        <div class="text-center">Sen</div>
                                        <div class="text-center">Sel</div>
                                        <div class="text-center">Rab</div>
                                        <div class="text-center">Kam</div>
                                        <div class="text-center">Jum</div>
                                        <div class="text-center">Sab</div>
                                        <div class="text-center">Min</div>
                                    </div>
                                    <div id="rkpGridL" class="mt-1 grid grid-cols-7"></div>
                                </div>
<div class="rounded-xl border border-slate-200 p-3">
                                    <div class="flex items-center justify-between">
                                        <div class="w-8"></div>
                                        <div class="flex items-center gap-2">
                                            <div class="relative">
                                                <button type="button" id="rkpMonthBtnR"
                                                    class="h-7 rounded-full bg-slate-100 px-3 text-xs font-semibold text-slate-700 inline-flex items-center gap-2 hover:bg-slate-200">
                                                    <span id="rkpMonthLabelR"></span>
                                                    <svg width="12" height="12" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                </button>
                                                <div id="rkpMonthMenuR"
                                                    class="absolute left-0 mt-1 w-36 rounded-xl border border-slate-200 bg-white shadow-lg p-1 hidden z-50 max-h-48 overflow-auto">
                                                    <div id="rkpMonthItemsR" class="text-sm"></div>
                                                </div>
                                            </div>
                                            <div class="relative">
                                                <button type="button" id="rkpYearBtnR"
                                                    class="h-7 rounded-full bg-slate-100 px-3 text-xs font-semibold text-slate-700 inline-flex items-center gap-2 hover:bg-slate-200">
                                                    <span id="rkpYearLabelR"></span>
                                                    <svg width="12" height="12" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                </button>
                                                <div id="rkpYearMenuR"
                                                    class="absolute left-0 mt-1 w-24 rounded-xl border border-slate-200 bg-white shadow-lg p-1 hidden z-50 max-h-48 overflow-auto">
                                                    <div id="rkpYearItemsR" class="text-sm"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" id="rkpNext"
                                            class="h-8 w-8 rounded-lg border border-slate-200 hover:bg-slate-50 flex items-center justify-center">›</button>
                                    </div>
                                    <div class="mt-3 grid grid-cols-7 gap-1 text-xs text-slate-500">
                                        <div class="text-center">Sen</div>
                                        <div class="text-center">Sel</div>
                                        <div class="text-center">Rab</div>
                                        <div class="text-center">Kam</div>
                                        <div class="text-center">Jum</div>
                                        <div class="text-center">Sab</div>
                                        <div class="text-center">Min</div>
                                    </div>
                                    <div id="rkpGridR" class="mt-1 grid grid-cols-7"></div>
                                </div>
                            </div>
<div class="mt-4 flex justify-end gap-2">
                                <button type="button" id="rkpClear"
                                    class="px-4 py-2 text-xs rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">Batal</button>
                                <button type="button" id="rkpApply"
                                    class="px-4 py-2 text-xs rounded-lg bg-[#303481] text-white hover:bg-[#10134B]">Terapkan</button>
                            </div>
                        </div>
<input type="hidden" id="rkpStartHidden" x-ref="startDate">
                        <input type="hidden" id="rkpEndHidden" x-ref="endDate">
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 flex-shrink-0 sm:flex-shrink w-full sm:w-auto">
                    <button @click="fetchData()"
                        class="flex-1 sm:flex-none h-11 px-6 rounded-lg bg-gradient-to-r from-blue-900 to-blue-800 text-white font-semibold hover:shadow-lg hover:shadow-blue-900/30 transition-all duration-200 active:scale-95 flex items-center justify-center gap-2">
                        <svg x-show="!loading" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <svg x-show="loading" x-cloak class="animate-spin h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-show="!loading">Cari</span>
                        <span x-show="loading" x-cloak>Memuat...</span>
                    </button>
                    <button @click="resetFilter()"
                        class="flex-1 sm:flex-none h-11 px-4 rounded-lg border-2 border-slate-200 text-slate-700 font-semibold hover:bg-slate-50 hover:border-slate-300 transition-all duration-200 active:scale-95">
                        Reset
                    </button>
                    <button type="button" @click="openLoggerFilter()"
                        class="flex-1 sm:flex-none h-11 px-4 rounded-lg border-2 border-indigo-600 text-indigo-700 font-semibold hover:bg-indigo-50 hover:border-indigo-700 transition-all duration-200 active:scale-95 flex items-center justify-center gap-2 whitespace-nowrap">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 01.8 1.6l-6.2 8.27V19a1 1 0 01-.55.9l-4 2A1 1 0 019 21v-8.13L2.2 4.6A1 1 0 013 4z"/>
                        </svg>
                        <span>Filter Lokasi</span>
                        <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-xs text-indigo-800"
                            x-text="`${selectedLoggerIds.length}/${loggerOptions.length}`"></span>
                    </button>
                    <button type="button" @click="openUploadModal()"
                        class="flex-1 sm:flex-none h-11 px-4 rounded-lg border-2 border-emerald-600 text-emerald-700 font-semibold hover:bg-emerald-50 hover:border-emerald-700 transition-all duration-200 active:scale-95 flex items-center justify-center gap-2 whitespace-nowrap">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Upload CSV
                    </button>
                    <!-- <button type="button" @click="window.location.href='{{ route('data-masuk.index') }}'"
                        class="flex-1 sm:flex-none h-11 px-4 rounded-lg border-2 border-indigo-600 text-indigo-700 font-semibold hover:bg-indigo-50 transition-all duration-200 active:scale-95 whitespace-nowrap">
                        Data per Logger
                    </button> -->
                </div>
            </div>

            <div x-show="errorMessage" x-cloak class="mt-4 p-3 bg-red-50 border-l-4 border-red-500 rounded-lg">
                <p class="text-sm text-red-700 font-medium" x-text="errorMessage"></p>
            </div>
        </div>
<div x-show="dataLoaded" x-cloak class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <div class="rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 ring-1 ring-blue-200 px-5 py-4">
                <p class="text-xs font-semibold text-blue-600 uppercase tracking-wide">Total Lokasi</p>
                <p class="text-2xl font-bold text-blue-900 mt-1" x-text="displayedLoggers().length"></p>
            </div>
            <div class="rounded-lg bg-gradient-to-br from-emerald-50 to-emerald-100 ring-1 ring-emerald-200 px-5 py-4">
                <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wide">Rata-rata Kelengkapan</p>
                <p class="text-2xl font-bold text-emerald-900 mt-1" x-text="overallAvg() + '%'"></p>
            </div>
            <div class="rounded-lg bg-gradient-to-br from-purple-50 to-purple-100 ring-1 ring-purple-200 px-5 py-4">
                <p class="text-xs font-semibold text-purple-600 uppercase tracking-wide">Rentang Hari</p>
                <p class="text-2xl font-bold text-purple-900 mt-1" x-text="dates.length + ' hari'"></p>
            </div>
            <div class="rounded-lg bg-gradient-to-br from-orange-50 to-orange-100 ring-1 ring-orange-200 px-5 py-4">
                <p class="text-xs font-semibold text-orange-600 uppercase tracking-wide">Lokasi Kurang Lengkap</p>
                <p class="text-2xl font-bold text-orange-900 mt-1" x-text="displayedLoggers().filter(l => l.overall_pct < 95).length"></p>
            </div>
        </div>
<div x-show="dataLoaded" x-cloak class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
<div class="px-6 py-3 border-b border-slate-200 flex flex-wrap items-center gap-4 bg-slate-50">
                <span class="text-xs font-semibold text-slate-600 uppercase tracking-wide mr-2">Keterangan:</span>
                <div class="flex items-center gap-1.5">
                    <span class="inline-block h-3 w-3 rounded-full bg-emerald-500"></span>
                    <span class="text-xs text-slate-600">> 95% (Baik)</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="inline-block h-3 w-3 rounded-full bg-yellow-400"></span>
                    <span class="text-xs text-slate-600">60% - 94% (Sedang)</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="inline-block h-3 w-3 rounded-full bg-red-500"></span>
                    <span class="text-xs text-slate-600">< 60% (Kurang)</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="inline-block h-3 w-3 rounded-full bg-slate-300"></span>
                    <span class="text-xs text-slate-600">Belum ada data</span>
                </div>
            </div>

            <div class="overflow-x-auto" style="-webkit-overflow-scrolling: touch; scroll-behavior: smooth;">
                <table class="w-full text-left text-sm text-slate-600 whitespace-nowrap border-separate border-spacing-0">
                    <thead class="text-xs font-bold text-neutral-950 uppercase">
<tr class="bg-neutral-300">
<th class="hidden sm:table-cell sticky left-0 z-30 bg-neutral-300 px-3 py-2 min-w-[2.5rem] text-center" rowspan="2">No</th>
<th class="hidden sm:table-cell sticky sm:left-[2.5rem] z-30 bg-neutral-300 px-4 py-2 min-w-[7rem]" rowspan="2">ID Logger</th>
<th class="sticky left-0 sm:left-[9.5rem] z-30 bg-neutral-300 px-4 py-2 min-w-[8rem] sm:min-w-[11rem]" rowspan="2"
                                style="box-shadow: 4px 0 6px rgba(0,0,0,0.12)">Nama Lokasi</th>
                            <template x-for="group in monthGroups()" :key="group.label">
                                <th class="px-4 py-2 text-center border-l-2 border-neutral-400"
                                    :colspan="group.count"
                                    x-text="group.label">
                                </th>
                            </template>
                        </tr>
<tr class="bg-neutral-200">
                            <template x-for="date in dates" :key="date">
                                <th class="px-3 py-2 text-center min-w-[5.5rem] border-l border-neutral-300"
                                    x-text="formatDay(date)"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        <template x-for="(logger, idx) in displayedLoggers()" :key="logger.id">
                            <tr class="hover:bg-slate-50 transition-colors">
<td class="hidden sm:table-cell sticky left-0 z-10 bg-white px-3 py-3 text-center font-medium text-slate-500 min-w-[2.5rem] border-r border-slate-100" x-text="idx + 1"></td>
<td class="hidden sm:table-cell sticky sm:left-[2.5rem] z-10 bg-white px-4 py-3 font-mono text-xs text-slate-800 min-w-[7rem] border-r border-slate-100" x-text="logger.id"></td>
<td class="sticky left-0 sm:left-[9.5rem] z-10 bg-white px-3 sm:px-4 py-3 font-semibold text-slate-900 min-w-[8rem] sm:min-w-[11rem] text-sm"
                                    style="box-shadow: 4px 0 6px rgba(0,0,0,0.09)" x-text="logger.name"></td>
<template x-for="day in logger.days" :key="day.date">
                                    <td class="px-4 py-3 text-center">
                                        <template x-if="day.expected === 0">
                                            <span class="text-slate-400 text-xs">–</span>
                                        </template>
                                        <template x-if="day.expected > 0">
                                            <button type="button"
                                                @click="openMissingModal(logger, day)"
                                                class="group w-full flex flex-col items-center gap-1 rounded-lg px-1 py-1 -my-1 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-300 transition-colors cursor-pointer"
                                                :title="`Lihat menit hilang — ${day.date}`">
                                                <span class="text-sm font-bold group-hover:underline"
                                                    :class="pctTextClass(day.pct)"
                                                    x-text="parseFloat(day.pct).toFixed(1) + '%'">
                                                </span>
                                                <div class="w-full h-1.5 rounded-full bg-slate-200 overflow-hidden">
                                                    <div class="h-full rounded-full transition-all duration-500"
                                                        :class="pctBarClass(day.pct)"
                                                        :style="`width: ${Math.min(100, day.pct)}%`">
                                                    </div>
                                                </div>
                                                <span class="text-[11px] text-slate-500 leading-tight">
                                                    <span x-text="day.count.toLocaleString('id-ID')"></span>/<span x-text="day.expected.toLocaleString('id-ID')"></span>
                                                </span>
                                            </button>
                                        </template>
                                    </td>
                                </template>
                            </tr>
                        </template>
<template x-if="displayedLoggers().length === 0 && dataLoaded">
                            <tr>
                                <td :colspan="5 + dates.length" class="px-6 py-12 text-center text-sm text-slate-500"
                                    x-text="loggers.length === 0
                                        ? 'Tidak ada data untuk rentang tanggal yang dipilih.'
                                        : 'Tidak ada lokasi yang dipilih. Buka Filter Lokasi untuk menampilkan data.'">
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
<div x-show="!dataLoaded && !loading" x-cloak class="text-center py-16 px-6">
            <div class="flex justify-center mb-6">
                <div class="h-24 w-24 rounded-full bg-gradient-to-br from-blue-100 to-blue-50 ring-4 ring-blue-200 flex items-center justify-center">
                    <svg class="h-12 w-12 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-2">Rekap Data Kelengkapan</h3>
            <p class="text-slate-500 max-w-md mx-auto">Pilih rentang tanggal, kemudian klik <strong>Cari</strong> untuk menampilkan rekap kelengkapan data seluruh lokasi.</p>
        </div>

        {{-- ===== MODAL FILTER LOKASI ===== --}}
        <template x-teleport="body">
        <div x-show="loggerFilterOpen" x-cloak
            class="fixed inset-0 z-[99990] flex items-center justify-center p-4"
            role="dialog" aria-modal="true" aria-labelledby="logger-filter-title"
            @keydown.escape.window="closeLoggerFilter()">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="closeLoggerFilter()"></div>
            <div class="relative z-10 flex max-h-[85vh] w-full max-w-xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-6 py-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-indigo-100">
                            <svg class="h-5 w-5 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 4a1 1 0 011-1h16a1 1 0 01.8 1.6l-6.2 8.27V19a1 1 0 01-.55.9l-4 2A1 1 0 019 21v-8.13L2.2 4.6A1 1 0 013 4z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 id="logger-filter-title" class="text-base font-bold text-slate-900">Pilih Lokasi yang Ditampilkan</h3>
                            <p class="text-xs text-slate-500">
                                <span x-text="loggerFilterDraft.length"></span> dari
                                <span x-text="loggerOptions.length"></span> lokasi dipilih
                            </p>
                        </div>
                    </div>
                    <button type="button" @click="closeLoggerFilter()" aria-label="Tutup filter lokasi"
                        class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-3">
                    <p class="text-xs text-slate-500">Centang lokasi yang ingin terlihat pada rekap.</p>
                    <div class="flex items-center gap-3 text-xs font-semibold">
                        <button type="button" @click="selectAllLoggerOptions()" class="text-indigo-700 hover:text-indigo-900">Pilih semua</button>
                        <button type="button" @click="clearLoggerOptions()" class="text-slate-500 hover:text-slate-800">Hapus semua</button>
                    </div>
                </div>

                <div class="min-h-0 flex-1 overflow-y-auto px-6 py-4">
                    <div class="space-y-4">
                        <template x-for="group in getLoggerGroups()" :key="'project-' + group.instansi_id">
                            <section class="overflow-hidden rounded-xl border border-slate-200">
                                <div class="flex items-center gap-3 border-b border-slate-200 bg-slate-50 px-4 py-3 hover:bg-slate-100">
                                    <input type="checkbox"
                                        :id="'project-checkbox-' + group.instansi_id"
                                        class="h-4 w-4 flex-shrink-0 rounded border-slate-300 text-indigo-700 focus:ring-indigo-500"
                                        :checked="isProjectGroupAllChecked(group)"
                                        x-effect="$el.indeterminate = isProjectGroupIndeterminate(group)"
                                        @change="toggleProjectGroup(group, $event.target.checked)">
                                    <button type="button"
                                        class="flex min-w-0 flex-1 items-center gap-3 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2"
                                        @click="toggleProjectGroupOpen(group)"
                                        :aria-expanded="isProjectGroupOpen(group).toString()"
                                        :aria-controls="'project-locations-' + group.instansi_id"
                                        :aria-label="`${isProjectGroupOpen(group) ? 'Tutup' : 'Buka'} project ${group.instansi_name}`">
                                        <span class="min-w-0 flex-1">
                                            <span class="block truncate text-sm font-bold text-slate-900" x-text="group.instansi_name"></span>
                                            <span class="block text-xs text-slate-500"
                                                x-text="`${selectedProjectLoggerCount(group)}/${group.loggers.length} lokasi dipilih`"></span>
                                        </span>
                                        <span class="rounded-full bg-white px-2 py-0.5 text-[12px] font-semibold text-slate-500 ring-1 ring-slate-200">Project</span>
                                        <svg class="h-4 w-4 flex-shrink-0 text-slate-400 transition-transform"
                                            :class="isProjectGroupOpen(group) ? 'rotate-180' : ''"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9l6 6 6-6"/>
                                        </svg>
                                    </button>
                                </div>

                                <div x-show="isProjectGroupOpen(group)" x-collapse x-cloak
                                    :id="'project-locations-' + group.instansi_id"
                                    class="divide-y divide-slate-100 px-2">
                                    <template x-for="logger in group.loggers" :key="'project-location-' + logger.id">
                                        <label class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 transition-colors hover:bg-indigo-50/60">
                                            <input type="checkbox"
                                                class="h-4 w-4 rounded border-slate-300 text-indigo-700 focus:ring-indigo-500"
                                                :checked="loggerFilterDraft.includes(String(logger.id))"
                                                @change="toggleLoggerOption(logger.id, $event.target.checked)">
                                            <span class="min-w-0 flex-1">
                                                <span class="block truncate text-sm font-semibold text-slate-900" x-text="logger.name"></span>
                                                <span class="block text-xs text-slate-500" x-text="`ID ${logger.id}`"></span>
                                            </span>
                                            <svg class="h-4 w-4 flex-shrink-0 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </label>
                                    </template>
                                </div>
                            </section>
                        </template>

                        <div x-show="getLoggerGroups().length === 0"
                            class="rounded-xl border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500">
                            Belum ada lokasi yang dapat diakses.
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4">
                    <button type="button" @click="closeLoggerFilter()"
                        class="h-10 rounded-lg border-2 border-slate-200 px-5 text-sm font-semibold text-slate-700 transition-all hover:bg-slate-100">
                        Batal
                    </button>
                    <button type="button" @click="applyLoggerFilter()"
                        class="h-10 rounded-lg bg-indigo-700 px-6 text-sm font-semibold text-white transition-all hover:bg-indigo-800 focus:outline-none focus:ring-4 focus:ring-indigo-200">
                        Terapkan
                    </button>
                </div>
            </div>
        </div>
        </template>

        {{-- ===== MODAL UPLOAD CSV (di dalam main x-data agar share state) ===== --}}
        <template x-teleport="body">
        <div x-show="uploadOpen" x-cloak
            class="fixed inset-0 z-[99990] flex items-center justify-center p-4"
            @keydown.escape.window="closeUploadModal()">
            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="closeUploadModal()"></div>
            {{-- Panel --}}
            <div class="relative z-10 w-full max-w-lg bg-white rounded-2xl shadow-2xl overflow-hidden">
                {{-- Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 bg-slate-50">
                    <div class="flex items-center gap-3">
                        <div class="h-9 w-9 rounded-xl bg-emerald-100 flex items-center justify-center">
                            <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Upload Data CSV</h3>
                            <p class="text-xs text-slate-500">Tambah data yang hilang dari file CSV</p>
                        </div>
                    </div>
                    <button @click="closeUploadModal()" class="h-8 w-8 rounded-lg hover:bg-slate-200 flex items-center justify-center text-slate-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                {{-- Body --}}
                <div class="px-6 py-5 space-y-4">
                    {{-- Location Dropdown --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pilih Lokasi</label>
                        <select x-model="uploadLoggerId"
                            class="w-full h-10 rounded-lg border border-slate-300 px-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-500 bg-white">
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach($loggerOptions as $logger)
                                <option value="{{ $logger->id_logger }}">{{ $logger->nama_pos ?: $logger->id_logger }} &mdash; {{ $logger->id_logger }}</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- File Picker (multiple) --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">File CSV <span class="font-normal text-slate-400">(bisa lebih dari satu)</span></label>
                        <div class="relative border-2 border-dashed rounded-xl p-4 text-center cursor-pointer transition-colors"
                            :class="uploadFiles.length ? 'border-emerald-400 bg-emerald-50' : 'border-slate-300 hover:border-slate-400 bg-slate-50'"
                            @click="$refs.csvInput.click()">
                            <input type="file" accept=".csv,text/csv" multiple x-ref="csvInput" class="hidden"
                                @change="uploadFiles = Array.from($event.target.files)">
                            <template x-if="!uploadFiles.length">
                                <div>
                                    <svg class="mx-auto h-8 w-8 text-slate-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-sm text-slate-500">Klik untuk pilih file <span class="font-semibold text-slate-700">.csv</span></p>
                                    <p class="text-xs text-slate-400 mt-0.5">Bisa pilih lebih dari satu &bull; Maks. 10 MB per file</p>
                                </div>
                            </template>
                            <template x-if="uploadFiles.length">
                                <div class="space-y-1 text-left">
                                    <template x-for="(f, i) in uploadFiles" :key="i">
                                        <div class="flex items-center gap-2 bg-white rounded-lg px-3 py-1.5 ring-1 ring-emerald-200">
                                            <svg class="h-4 w-4 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            <span class="text-xs font-medium text-slate-700 flex-1 truncate" x-text="f.name"></span>
                                            <span class="text-xs text-slate-400" x-text="(f.size/1024).toFixed(1)+' KB'"></span>
                                            {{-- status per file --}}
                                            <span x-show="fileStatuses[i] === 'uploading'" class="text-xs text-blue-500 animate-pulse">↑</span>
                                            <span x-show="fileStatuses[i] === 'done'" class="text-xs text-emerald-600 font-bold">✓</span>
                                            <span x-show="fileStatuses[i] === 'error'" class="text-xs text-red-500 font-bold">✗</span>
                                        </div>
                                    </template>
                                    <button type="button" @click.stop="uploadFiles = []; fileStatuses = []; $refs.csvInput.value = ''"
                                        class="mt-1 text-xs text-red-500 hover:text-red-700 underline">Hapus semua file</button>
                                </div>
                            </template>
                        </div>
                    </div>
                    {{-- Catatan format --}}
                    <div class="rounded-lg bg-blue-50 border border-blue-200 px-4 py-3">
                        <p class="text-xs font-semibold text-blue-700 mb-1">Format CSV yang diharapkan:</p>
                        <p class="text-xs text-blue-600 font-mono">id_alat, tanggal, jam, [kolom 1], [kolom 2], ..., [kolom 16]</p>
                        <p class="text-xs text-blue-500 mt-1">Kolom setelah <span class="font-semibold">jam</span> akan dimasukkan secara urut → sensor1, sensor2, ..., sensor16. Nama kolom bebas.</p>
                    </div>
                    {{-- Hasil upload (akumulasi semua file) --}}
                    <div x-show="uploadResults.length" x-cloak class="space-y-2 max-h-48 overflow-y-auto">
                        <template x-for="(res, i) in uploadResults" :key="i">
                            <div class="rounded-lg border px-3 py-2 text-xs"
                                :class="res.success ? 'bg-emerald-50 border-emerald-200' : 'bg-red-50 border-red-200'">
                                <p class="font-semibold truncate" :class="res.success ? 'text-emerald-800' : 'text-red-700'" x-text="res.filename"></p>
                                <template x-if="res.success">
                                    <p class="text-slate-600 mt-0.5">
                                        <span class="font-bold text-emerald-700" x-text="res.inserted"></span> ditambahkan &bull;
                                        <span x-text="res.skipped"></span> dilewati
                                    </p>
                                </template>
                                <template x-if="!res.success">
                                    <p class="text-red-600 mt-0.5" x-text="res.message"></p>
                                </template>
                            </div>
                        </template>
                    </div>
                    {{-- Upload error global --}}
                    <div x-show="uploadError" x-cloak class="rounded-lg bg-red-50 border border-red-200 px-4 py-3">
                        <p class="text-xs font-semibold text-red-700" x-text="uploadError"></p>
                    </div>
                </div>
                {{-- Footer --}}
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex justify-end gap-3">
                    <button type="button" @click="closeUploadModal()"
                        class="h-10 px-5 rounded-lg border-2 border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-100 transition-all">
                        Tutup
                    </button>
                    <button type="button" @click="doUpload()"
                        :disabled="uploading || !uploadLoggerId || !uploadFiles.length"
                        class="h-10 px-6 rounded-lg bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        <svg x-show="uploading" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-show="!uploading" x-text="uploadFiles.length > 1 ? 'Upload ' + uploadFiles.length + ' File' : 'Upload'"></span>
                        <span x-show="uploading" x-cloak x-text="'Mengupload ' + (uploadCurrentIdx+1) + '/' + uploadFiles.length + '...'"></span>
                    </button>
                </div>
            </div>
        </div>
        </template>

        {{-- ===== MODAL MENIT HILANG ===== --}}
        {{-- Teleport ke body: #mainContent membuat containing block sehingga
             fixed inset-0 tidak menutupi seluruh viewport bila tidak di-teleport. --}}
        <template x-teleport="body">
        <div x-show="missingOpen" x-cloak
            class="fixed inset-0 z-[99990] flex items-center justify-center p-4"
            @keydown.escape.window="closeMissingModal()">
            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="closeMissingModal()"></div>
            {{-- Panel --}}
            <div class="relative z-10 w-full max-w-lg bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[85vh]">
                {{-- Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 bg-slate-50 flex-shrink-0">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-9 w-9 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-slate-900 truncate" x-text="missingTitle"></h3>
                            <p class="text-xs text-slate-500" x-text="missingDateLabel"></p>
                        </div>
                    </div>
                    <button @click="closeMissingModal()" class="h-8 w-8 rounded-lg hover:bg-slate-200 flex items-center justify-center text-slate-500 flex-shrink-0">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                {{-- Body --}}
                <div class="px-6 py-5 overflow-y-auto">
                    {{-- Loading --}}
                    <div x-show="missingLoading" class="flex items-center justify-center py-10 text-slate-500">
                        <svg class="animate-spin h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-sm">Memuat menit hilang...</span>
                    </div>
                    {{-- Error --}}
                    <div x-show="!missingLoading && missingError" x-cloak class="rounded-lg bg-red-50 border border-red-200 px-4 py-3">
                        <p class="text-sm font-semibold text-red-700" x-text="missingError"></p>
                    </div>
                    {{-- Content --}}
                    <template x-if="!missingLoading && !missingError">
                        <div>
                            {{-- Summary --}}
                            <div class="flex items-center justify-between rounded-lg bg-slate-50 border border-slate-200 px-4 py-3 mb-4">
                                <div class="text-sm text-slate-600">
                                    <span class="font-bold text-slate-900" x-text="missingPresent.toLocaleString('id-ID')"></span>/<span x-text="missingExpected.toLocaleString('id-ID')"></span> menit terisi
                                </div>
                                <div class="text-sm font-bold"
                                    :class="missingTotal === 0 ? 'text-emerald-600' : 'text-amber-600'">
                                    <span x-text="missingTotal.toLocaleString('id-ID')"></span> menit hilang
                                </div>
                            </div>
                            {{-- All complete --}}
                            <div x-show="missingTotal === 0" class="flex flex-col items-center justify-center py-8 text-emerald-600">
                                <svg class="h-12 w-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-sm font-semibold">Semua menit lengkap 🎉</p>
                            </div>
                            {{-- Ranges list --}}
                            <div x-show="missingTotal > 0" class="space-y-1.5">
                                <template x-for="(r, i) in missingRanges" :key="i">
                                    <div class="flex items-center justify-between rounded-lg border border-slate-200 px-3 py-2 hover:bg-slate-50">
                                        <span class="font-mono text-sm text-slate-800"
                                            x-text="r.start === r.end ? r.start : (r.start + ' – ' + r.end)"></span>
                                        <span class="text-xs font-medium text-amber-700 bg-amber-50 rounded-full px-2 py-0.5"
                                            x-text="r.count.toLocaleString('id-ID') + ' menit'"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
                {{-- Footer --}}
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex justify-end flex-shrink-0">
                    <button type="button" @click="closeMissingModal()"
                        class="h-10 px-5 rounded-lg border-2 border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-100 transition-all">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
        </template>
    </div>

    <script>
        function rekapData(loggerOptions = []) {
            const today = new Date();
            const sevenDaysAgo = new Date(today);
            sevenDaysAgo.setDate(today.getDate() - 6);

            const fmt = (d) => d.toLocaleDateString('en-CA'); // local YYYY-MM-DD, not UTC

            return {
                filters: {
                    start_date: fmt(sevenDaysAgo),
                    end_date: fmt(today),
                },
                loading: false,
                dataLoaded: false,
                errorMessage: '',
                dates: [],
                loggers: [],

                // --- Filter lokasi ---
                loggerOptions,
                loggerFilterOpen: false,
                selectedLoggerIds: loggerOptions.map((logger) => String(logger.id)),
                loggerFilterDraft: [],
                projectGroupOpenIds: [],
                projectGroupAccordionInitialized: false,

                displayedLoggers() {
                    const selected = new Set(this.selectedLoggerIds.map(String));
                    return this.loggers.filter((logger) => selected.has(String(logger.id)));
                },

                openLoggerFilter() {
                    this.loggerFilterDraft = [...this.selectedLoggerIds];
                    this.ensureProjectGroupAccordionState();
                    this.loggerFilterOpen = true;
                },

                closeLoggerFilter() {
                    this.loggerFilterOpen = false;
                },

                getLoggerGroups() {
                    const groups = {};
                    this.loggerOptions.forEach((logger) => {
                        const key = logger.instansi_id === null ? 'none' : String(logger.instansi_id);
                        if (!groups[key]) {
                            groups[key] = {
                                instansi_id: key,
                                instansi_name: logger.instansi_name || 'Tanpa Project',
                                loggers: [],
                            };
                        }
                        groups[key].loggers.push(logger);
                    });
                    return Object.values(groups);
                },

                ensureProjectGroupAccordionState() {
                    const available = this.getLoggerGroups().map((group) => String(group.instansi_id));
                    if (!this.projectGroupAccordionInitialized) {
                        this.projectGroupOpenIds = [...available];
                        this.projectGroupAccordionInitialized = true;
                        return;
                    }
                    this.projectGroupOpenIds = this.projectGroupOpenIds
                        .map(String)
                        .filter((id) => available.includes(id));
                },

                isProjectGroupOpen(group) {
                    return this.projectGroupOpenIds.includes(String(group.instansi_id));
                },

                toggleProjectGroupOpen(group) {
                    const id = String(group.instansi_id);
                    if (this.projectGroupOpenIds.includes(id)) {
                        this.projectGroupOpenIds = this.projectGroupOpenIds.filter((value) => value !== id);
                        return;
                    }
                    this.projectGroupOpenIds.push(id);
                },

                selectedProjectLoggerCount(group) {
                    return group.loggers.filter((logger) =>
                        this.loggerFilterDraft.includes(String(logger.id))).length;
                },

                isProjectGroupAllChecked(group) {
                    return group.loggers.length > 0
                        && group.loggers.every((logger) =>
                            this.loggerFilterDraft.includes(String(logger.id)));
                },

                isProjectGroupIndeterminate(group) {
                    const selected = this.selectedProjectLoggerCount(group);
                    return selected > 0 && selected < group.loggers.length;
                },

                toggleProjectGroup(group, checked) {
                    group.loggers.forEach((logger) =>
                        this.toggleLoggerOption(logger.id, checked));
                },

                toggleLoggerOption(loggerId, checked) {
                    const id = String(loggerId);
                    if (checked) {
                        if (!this.loggerFilterDraft.includes(id)) {
                            this.loggerFilterDraft.push(id);
                        }
                        return;
                    }
                    this.loggerFilterDraft = this.loggerFilterDraft.filter((value) => value !== id);
                },

                selectAllLoggerOptions() {
                    this.loggerFilterDraft = this.loggerOptions.map((logger) => String(logger.id));
                },

                clearLoggerOptions() {
                    this.loggerFilterDraft = [];
                },

                applyLoggerFilter() {
                    const available = new Set(this.loggerOptions.map((logger) => String(logger.id)));
                    this.selectedLoggerIds = this.loggerFilterDraft
                        .map(String)
                        .filter((id) => available.has(id));
                    this.loggerFilterOpen = false;
                },

                // --- Modal menit hilang ---
                missingOpen:     false,
                missingLoading:  false,
                missingError:    '',
                missingTitle:    '',
                missingDateLabel:'',
                missingExpected: 0,
                missingPresent:  0,
                missingTotal:    0,
                missingRanges:   [],

                async openMissingModal(logger, day) {
                    this.missingOpen      = true;
                    this.missingLoading   = true;
                    this.missingError     = '';
                    this.missingRanges    = [];
                    this.missingTotal     = 0;
                    this.missingExpected  = 0;
                    this.missingPresent   = 0;
                    this.missingTitle     = logger.name;
                    const d = new Date(day.date + 'T00:00:00');
                    this.missingDateLabel = d.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });

                    try {
                        const params = new URLSearchParams({ logger_id: logger.id, date: day.date });
                        const resp = await fetch(`/api/rekap-data/missing-minutes?${params}`, {
                            headers: { 'Accept': 'application/json' }
                        });
                        const data = await resp.json();

                        if (resp.ok && data.success) {
                            this.missingExpected = data.expected;
                            this.missingPresent  = data.present;
                            this.missingTotal    = data.total_missing;
                            this.missingRanges   = data.ranges;
                        } else {
                            this.missingError = data.message || 'Gagal memuat menit hilang.';
                        }
                    } catch (err) {
                        this.missingError = 'Terjadi kesalahan saat menghubungi server.';
                    } finally {
                        this.missingLoading = false;
                    }
                },

                closeMissingModal() {
                    this.missingOpen = false;
                },

                overallAvg() {
                    const visibleLoggers = this.displayedLoggers();
                    if (!visibleLoggers.length) return '0.0';
                    const sum = visibleLoggers.reduce((a, logger) => a + logger.overall_pct, 0);
                    return (sum / visibleLoggers.length).toFixed(1);
                },

                async fetchData() {
                    const startInput = document.getElementById('rkpStartHidden');
                    const endInput   = document.getElementById('rkpEndHidden');
                    const sd = (startInput && startInput.value) || this.filters.start_date;
                    const ed = (endInput   && endInput.value)   || this.filters.end_date;

                    if (!sd || !ed) {
                        this.errorMessage = 'Pilih rentang tanggal terlebih dahulu.';
                        return;
                    }

                    const start = new Date(sd);
                    const end   = new Date(ed);
                    const diffDays = Math.round((end - start) / 86400000);

                    if (diffDays < 0) {
                        this.errorMessage = 'Tanggal mulai harus sebelum tanggal akhir.';
                        return;
                    }
                    if (diffDays > 30) {
                        this.errorMessage = 'Rentang tanggal maksimal 31 hari.';
                        return;
                    }

                    this.filters.start_date = sd;
                    this.filters.end_date   = ed;
                    this.loading      = true;
                    this.errorMessage = '';
                    this.dataLoaded   = false;
                    this.dates        = [];
                    this.loggers      = [];

                    try {
                        const params = new URLSearchParams({ start_date: sd, end_date: ed });
                        const resp = await fetch(`/api/rekap-data?${params}`, {
                            headers: { 'Accept': 'application/json' }
                        });
                        const data = await resp.json();

                        if (resp.ok && data.success) {
                            this.dates      = data.dates;
                            this.loggers    = data.loggers;
                            this.dataLoaded = true;
                        } else {
                            this.errorMessage = data.message || 'Gagal memuat data.';
                        }
                    } catch (err) {
                        this.errorMessage = 'Terjadi kesalahan saat menghubungi server.';
                    } finally {
                        this.loading = false;
                    }
                },

                resetFilter() {
                    const today = new Date();
                    const sevenDaysAgo = new Date(today);
                    sevenDaysAgo.setDate(today.getDate() - 6);
                    const fmt = (d) => d.toLocaleDateString('en-CA'); // local YYYY-MM-DD, not UTC
                    const sd = fmt(sevenDaysAgo), ed = fmt(today);
                    this.filters = { start_date: sd, end_date: ed };
                    this.dataLoaded        = false;
                    this.dates             = [];
                    this.loggers           = [];
                    this.selectedLoggerIds = this.loggerOptions.map((logger) => String(logger.id));
                    this.loggerFilterDraft = [];
                    this.loggerFilterOpen  = false;
                    this.errorMessage      = '';
                    if (typeof window.rkpSetRange === 'function') {
                        window.rkpSetRange(sd, ed);
                    }
                },
                formatDay(dateStr) {
                    const d = new Date(dateStr + 'T00:00:00');
                    return d.toLocaleDateString('id-ID', { day: '2-digit' });
                },
                monthGroups() {
                    if (!this.dates.length) return [];
                    const groups = [];
                    let current = null;
                    for (const dateStr of this.dates) {
                        const d = new Date(dateStr + 'T00:00:00');
                        const label = d.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
                        if (current && current.label === label) {
                            current.count++;
                        } else {
                            current = { label, count: 1 };
                            groups.push(current);
                        }
                    }
                    return groups;
                },

                pctClass(pct) {
                    if (pct >= 95) return 'bg-emerald-100 text-emerald-800';
                    if (pct >= 60) return 'bg-yellow-100 text-yellow-800';
                    if (pct >  0)  return 'bg-red-100 text-red-800';
                    return 'bg-slate-100 text-slate-500';
                },

                pctBarClass(pct) {
                    if (pct >= 95) return 'bg-emerald-500';
                    if (pct >= 60) return 'bg-yellow-400';
                    return 'bg-red-500';
                },

                pctTextClass(pct) {
                    if (pct >= 95) return 'text-emerald-700';
                    if (pct >= 60) return 'text-yellow-600';
                    return 'text-red-600';
                },
            };
        }
    </script>

    <script>
        function csvUpload() {
            return {
                uploadOpen:       false,
                uploading:        false,
                uploadLoggerId:   '',
                uploadFiles:      [],   // array of File objects
                fileStatuses:     [],   // 'uploading' | 'done' | 'error' per index
                uploadResults:    [],   // hasil per file
                uploadError:      '',
                uploadCurrentIdx: 0,

                openUploadModal() {
                    this.uploadResults    = [];
                    this.fileStatuses     = [];
                    this.uploadError      = '';
                    this.uploadFiles      = [];
                    this.uploadCurrentIdx = 0;
                    this.uploadOpen       = true;
                },

                closeUploadModal() {
                    this.uploadOpen = false;
                },

                async doUpload() {
                    if (!this.uploadLoggerId || !this.uploadFiles.length) return;

                    this.uploading     = true;
                    this.uploadResults = [];
                    this.fileStatuses  = this.uploadFiles.map(() => null);
                    this.uploadError   = '';

                    const token = '{{ csrf_token() }}';
                    let anyInserted = false;

                    for (let i = 0; i < this.uploadFiles.length; i++) {
                        this.uploadCurrentIdx = i;
                        this.fileStatuses[i]  = 'uploading';
                        this.fileStatuses      = [...this.fileStatuses]; // trigger reactivity

                        const file = this.uploadFiles[i];
                        const form = new FormData();
                        form.append('logger_id', this.uploadLoggerId);
                        form.append('csv_file',  file);

                        try {
                            const resp = await fetch('{{ route("rekap-data.upload-csv") }}', {
                                method:  'POST',
                                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                                body:    form,
                            });
                            const data = await resp.json();

                            if (resp.ok && data.success) {
                                this.fileStatuses[i] = 'done';
                                this.uploadResults.push({
                                    success:  true,
                                    filename: file.name,
                                    inserted: data.inserted,
                                    skipped:  data.skipped,
                                    errors:   data.errors,
                                });
                                if (data.inserted > 0) anyInserted = true;
                            } else {
                                this.fileStatuses[i] = 'error';
                                this.uploadResults.push({
                                    success:  false,
                                    filename: file.name,
                                    message:  data.message || 'Upload gagal.',
                                });
                            }
                        } catch (err) {
                            this.fileStatuses[i] = 'error';
                            this.uploadResults.push({
                                success:  false,
                                filename: file.name,
                                message:  'Gagal menghubungi server.',
                            });
                        }

                        this.fileStatuses = [...this.fileStatuses];
                        this.uploadResults = [...this.uploadResults];
                    }

                    // Refresh rekap jika ada data baru
                    if (anyInserted && typeof this.fetchData === 'function' && this.dataLoaded) {
                        await this.fetchData();
                    }

                    this.uploading = false;
                },
            };
        }
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        (function initRkpRangePicker() {
            const MONTHS_ID  = ['Januari','Februari','Maret','April','Mei','Juni',
                                'Juli','Agustus','September','Oktober','November','Desember'];
            const MONTHS_SHORT = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];

            const wrap      = document.getElementById('rkpWrap');
            const panel     = document.getElementById('rkpPanel');
            const btn       = document.getElementById('rkpBtn');
            const rangeText = document.getElementById('rkpRangeText');
            const startBox  = document.getElementById('rkpStartBox');
            const endBox    = document.getElementById('rkpEndBox');
            const daysLabel = document.getElementById('rkpDays');
            const startHid  = document.getElementById('rkpStartHidden');
            const endHid    = document.getElementById('rkpEndHidden');
            const applyBtn  = document.getElementById('rkpApply');
            const clearBtn  = document.getElementById('rkpClear');
            const prevBtn   = document.getElementById('rkpPrev');
            const nextBtn   = document.getElementById('rkpNext');
            const gridL     = document.getElementById('rkpGridL');
            const gridR     = document.getElementById('rkpGridR');

            if (!wrap || !panel || !btn || !rangeText || !gridL || !gridR) return;
            const pad     = n => String(n).padStart(2, '0');
            const keyOf   = d => `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
            const fmtDisp = d => `${d.getDate()} ${MONTHS_SHORT[d.getMonth()]} ${d.getFullYear()}`;
            const daysDiff = (a, b) => Math.round(
                (new Date(b.getFullYear(), b.getMonth(), b.getDate()) -
                 new Date(a.getFullYear(), a.getMonth(), a.getDate())) / 86400000
            ) + 1;
            const now = new Date();
            const ago6 = new Date(now); ago6.setDate(now.getDate() - 6);
            let appliedStart = new Date(ago6.getFullYear(), ago6.getMonth(), ago6.getDate());
            let appliedEnd   = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            let tempStart = new Date(appliedStart);
            let tempEnd   = new Date(appliedEnd);
            let picking = false;
            let viewLeft = new Date(tempStart.getFullYear(), tempStart.getMonth(), 1);

            function syncRightFromLeft() {
                return new Date(viewLeft.getFullYear(), viewLeft.getMonth() + 1, 1);
            }
            function positionPanel() {
                const wasHidden = panel.classList.contains('hidden');
                if (wasHidden) {
                    panel.style.visibility = 'hidden';
                    panel.classList.remove('hidden');
                }
                const pw = panel.offsetWidth  || 640;
                const ph = panel.offsetHeight || 400;
                if (wasHidden) {
                    panel.classList.add('hidden');
                    panel.style.visibility = '';
                }
                const r    = wrap.getBoundingClientRect();
                const winW = window.innerWidth;
                const winH = window.innerHeight;
                let top  = r.bottom + 6;
                let left = r.left;
                if (left + pw > winW - 8) left = winW - pw - 8;
                if (left < 8) left = 8;
                if (top + ph > winH - 8) {
                    top = r.top - ph - 6;
                    if (top < 8) top = 8;
                }
                panel.style.top  = top + 'px';
                panel.style.left = left + 'px';
            }
            function setHeaderLabels() {
                const lY = viewLeft.getFullYear(), lM = viewLeft.getMonth();
                const rV = syncRightFromLeft();
                document.getElementById('rkpMonthLabelL').textContent = MONTHS_ID[lM];
                document.getElementById('rkpYearLabelL').textContent  = String(lY);
                document.getElementById('rkpMonthLabelR').textContent = MONTHS_ID[rV.getMonth()];
                document.getElementById('rkpYearLabelR').textContent  = String(rV.getFullYear());
            }
            function updateTopInfo() {
                startBox.textContent = fmtDisp(tempStart);
                endBox.textContent   = fmtDisp(tempEnd);
                daysLabel.textContent = `${daysDiff(tempStart, tempEnd)} hari`;
                rangeText.value = `${keyOf(tempStart)} – ${keyOf(tempEnd)}`;
            }
            function isBetween(d, a, b) {
                const t  = new Date(d.getFullYear(), d.getMonth(), d.getDate()).getTime();
                const ta = new Date(a.getFullYear(), a.getMonth(), a.getDate()).getTime();
                const tb = new Date(b.getFullYear(), b.getMonth(), b.getDate()).getTime();
                return t >= ta && t <= tb;
            }

            function renderMonthGrid(targetGrid, viewMonth) {
                const y = viewMonth.getFullYear(), m = viewMonth.getMonth();
                const first = new Date(y, m, 1);
                const daysInMonth = new Date(y, m + 1, 0).getDate();
                const offset = (first.getDay() + 6) % 7; // Mon=0

                targetGrid.innerHTML = '';
                for (let i = 0; i < offset; i++) {
                    const e = document.createElement('div');
                    e.className = 'h-9';
                    targetGrid.appendChild(e);
                }

                for (let d = 1; d <= daysInMonth; d++) {
                    const cur  = new Date(y, m, d);
                    const isS  = keyOf(cur) === keyOf(tempStart);
                    const isE  = keyOf(cur) === keyOf(tempEnd);
                    const isSE = isS && isE; // single-day (start === end)
                    const inRg = !isSE && isBetween(cur, tempStart, tempEnd);
                    const wrapper = document.createElement('div');
                    wrapper.className = 'relative h-9 flex items-center justify-center cursor-pointer';
                    if (!isSE && (inRg || isS || isE)) {
                        const strip = document.createElement('div');
                        strip.className = 'absolute inset-y-0 bg-[#E9EAFB] pointer-events-none';
                        if (isS)      strip.style.cssText = 'left:50%;right:0';  // right half for start
                        else if (isE) strip.style.cssText = 'left:0;right:50%';  // left half for end
                        else          strip.style.cssText = 'left:0;right:0';    // full width for in-range
                        wrapper.appendChild(strip);
                    }
                    const circle = document.createElement('div');
                    circle.textContent = String(d);
                    if (isS || isE) {
                        circle.className = 'relative z-10 w-8 h-8 rounded-full flex items-center justify-center text-[12px] bg-[#303481] text-white font-bold';
                    } else if (inRg) {
                        circle.className = 'relative z-10 w-8 h-8 flex items-center justify-center text-[12px] text-slate-700';
                    } else {
                        circle.className = 'relative z-10 w-8 h-8 rounded-full flex items-center justify-center text-[12px] text-slate-700 hover:bg-slate-100';
                    }
                    wrapper.appendChild(circle);

                    wrapper.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const clicked = new Date(y, m, d);
                        if (!picking) {
                            tempStart = clicked;
                            tempEnd   = clicked;
                            picking   = true;
                        } else {
                            tempEnd = clicked;
                            if (tempEnd.getTime() < tempStart.getTime()) {
                                const t = tempStart; tempStart = tempEnd; tempEnd = t;
                            }
                            picking = false;
                        }
                        updateTopInfo();
                        render();
                    });

                    targetGrid.appendChild(wrapper);
                }
            }
            function render() {
                setHeaderLabels();
                updateTopInfo();
                renderMonthGrid(gridL, viewLeft);
                renderMonthGrid(gridR, syncRightFromLeft());
            }
            function openPanel() {
                panel.classList.remove('hidden');
                positionPanel();
                closeMenus();
                render();
            }
            function closePanel() {
                panel.classList.add('hidden');
                picking   = false;
                closeMenus();
            }
            function closeMenus() {
                ['L','R'].forEach(s => {
                    const mm = document.getElementById('rkpMonthMenu' + s);
                    const ym = document.getElementById('rkpYearMenu'  + s);
                    if (mm) mm.classList.add('hidden');
                    if (ym) ym.classList.add('hidden');
                });
            }

            function buildMonthMenu(side) {
                const itemsEl = document.getElementById('rkpMonthItems' + side);
                if (!itemsEl) return;
                itemsEl.innerHTML = '';
                MONTHS_ID.forEach((name, idx) => {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'w-full text-left px-3 py-1.5 rounded-lg hover:bg-slate-100 text-xs text-slate-700';
                    b.textContent = name;
                    b.addEventListener('click', () => {
                        if (side === 'L') {
                            viewLeft = new Date(viewLeft.getFullYear(), idx, 1);
                        } else {
                            const rV = syncRightFromLeft();
                            const newR = new Date(rV.getFullYear(), idx, 1);
                            viewLeft = new Date(newR.getFullYear(), newR.getMonth() - 1, 1);
                        }
                        closeMenus();
                        render();
                    });
                    itemsEl.appendChild(b);
                });
            }

            function buildYearMenu(side) {
                const itemsEl = document.getElementById('rkpYearItems' + side);
                if (!itemsEl) return;
                itemsEl.innerHTML = '';
                const curY = (side === 'L' ? viewLeft : syncRightFromLeft()).getFullYear();
                for (let y = curY - 10; y <= curY + 10; y++) {
                    const b = document.createElement('div');
                    b.textContent = String(y);
                    b.className = 'px-3 py-1.5 rounded-lg cursor-pointer hover:bg-slate-100 text-xs text-center' +
                                  (y === curY ? ' font-bold text-[#303481]' : ' text-slate-700');
                    b.addEventListener('click', () => {
                        if (side === 'L') {
                            viewLeft = new Date(y, viewLeft.getMonth(), 1);
                        } else {
                            const rV  = syncRightFromLeft();
                            const newR = new Date(y, rV.getMonth(), 1);
                            viewLeft   = new Date(newR.getFullYear(), newR.getMonth() - 1, 1);
                        }
                        closeMenus();
                        render();
                    });
                    itemsEl.appendChild(b);
                }
            }

            ['L','R'].forEach(side => {
                const mBtn = document.getElementById('rkpMonthBtn' + side);
                const yBtn = document.getElementById('rkpYearBtn'  + side);
                const mMenu = document.getElementById('rkpMonthMenu' + side);
                const yMenu = document.getElementById('rkpYearMenu'  + side);

                if (mBtn) mBtn.addEventListener('click', e => {
                    e.stopPropagation();
                    buildMonthMenu(side);
                    mMenu.classList.toggle('hidden');
                    yMenu.classList.add('hidden');
                    document.getElementById('rkpMonthMenu' + (side === 'L' ? 'R' : 'L')).classList.add('hidden');
                    document.getElementById('rkpYearMenu'  + (side === 'L' ? 'R' : 'L')).classList.add('hidden');
                });
                if (yBtn) yBtn.addEventListener('click', e => {
                    e.stopPropagation();
                    buildYearMenu(side);
                    yMenu.classList.toggle('hidden');
                    mMenu.classList.add('hidden');
                    document.getElementById('rkpMonthMenu' + (side === 'L' ? 'R' : 'L')).classList.add('hidden');
                    document.getElementById('rkpYearMenu'  + (side === 'L' ? 'R' : 'L')).classList.add('hidden');
                });
                if (mMenu) mMenu.addEventListener('click', e => e.stopPropagation());
                if (yMenu) yMenu.addEventListener('click', e => e.stopPropagation());
            });
            if (prevBtn) prevBtn.addEventListener('click', () => {
                viewLeft = new Date(viewLeft.getFullYear(), viewLeft.getMonth() - 1, 1);
                render();
            });
            if (nextBtn) nextBtn.addEventListener('click', () => {
                viewLeft = new Date(viewLeft.getFullYear(), viewLeft.getMonth() + 1, 1);
                render();
            });
            clearBtn.addEventListener('click', () => {
                tempStart = new Date(appliedStart);
                tempEnd   = new Date(appliedEnd);
                picking   = false;
                viewLeft  = new Date(tempStart.getFullYear(), tempStart.getMonth(), 1);
                closePanel();
            });
            applyBtn.addEventListener('click', () => {
                if (!tempStart || !tempEnd) return;
                const diff = daysDiff(tempStart, tempEnd) - 1; // exclusive diff for 31-day cap
                if (diff > 30) {
                    alert('Rentang tanggal maksimal 31 hari.');
                    return;
                }

                appliedStart = new Date(tempStart);
                appliedEnd   = new Date(tempEnd);

                const sd = keyOf(appliedStart);
                const ed = keyOf(appliedEnd);

                startHid.value  = sd;
                endHid.value    = ed;
                rangeText.value = `${sd} – ${ed}`;
                const alpineEl = document.querySelector('[x-data]');
                if (alpineEl && alpineEl._x_dataStack) {
                    const comp = alpineEl._x_dataStack[0];
                    if (comp && comp.filters) {
                        comp.filters.start_date = sd;
                        comp.filters.end_date   = ed;
                    }
                }
                closePanel();
            });
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                panel.classList.contains('hidden') ? openPanel() : closePanel();
            });
            rangeText.addEventListener('focus', openPanel);

            document.addEventListener('click', (e) => {
                const path = typeof e.composedPath === 'function' ? e.composedPath() : [];
                const inside = path.length
                    ? (path.includes(wrap) || path.includes(panel))
                    : (wrap.contains(e.target) || panel.contains(e.target));
                if (!inside) closePanel();
            });
            document.addEventListener('scroll', () => {
                if (!panel.classList.contains('hidden')) positionPanel();
            }, true);
            window.addEventListener('resize', () => {
                if (!panel.classList.contains('hidden')) positionPanel();
            });
            window.rkpSetRange = function (sd, ed) {
                const parseYMD = s => { const p = s.split('-'); return new Date(+p[0], +p[1]-1, +p[2]); };
                appliedStart = sd ? parseYMD(sd) : new Date();
                appliedEnd   = ed ? parseYMD(ed) : new Date();
                tempStart = new Date(appliedStart);
                tempEnd   = new Date(appliedEnd);
                picking   = false;
                startHid.value  = sd || '';
                endHid.value    = ed || '';
                rangeText.value = (sd && ed) ? `${sd} – ${ed}` : '';
                viewLeft = new Date(tempStart.getFullYear(), tempStart.getMonth(), 1);
                render();
            };
            startHid.value  = keyOf(appliedStart);
            endHid.value    = keyOf(appliedEnd);
            rangeText.value = `${keyOf(appliedStart)} – ${keyOf(appliedEnd)}`;
            render();
            closePanel(); // start hidden
        })();
    });
    </script>

    <style>
        [x-cloak] { display: none !important; }
        .calendar-input { padding-left: 0.75rem; }
    </style>
@endsection
