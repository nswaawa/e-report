@extends('layouts.app')

@section('content')

<div>
                    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h1
                                class="font-display text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl"
                            >
                                Pengaduan Saya
                            </h1>
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                                Semua pengaduan dan perkembangannya dalam satu tempat.
                            </p>
                        </div>
                        <a
                            href="{{ route('laporan.create') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition bg-blue-600 text-white shadow-sm shadow-blue-200 hover:bg-blue-700"
                        >
                            <svg
                                class="h-4 w-4 shrink-0"
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                                focusable="false"
                            >
                                <path d="M5 12h14"></path>
                                <path d="M12 5v14"></path>
                            </svg>
                            Buat Pengaduan
                        </a>
                    </div>

                    <div
                        class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:flex-row"
                    >
                        <div class="relative flex-1">
                            <label for="search" class="sr-only">Cari pengaduan</label>
                            <span class="pointer-events-none absolute top-3.5 left-3 text-slate-400">
                                <svg
                                    class="h-4 w-4 shrink-0"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                    focusable="false"
                                >
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.3-4.3"></path>
                                </svg>
                            </span>
                            <input
                                id="search"
                                type="search"
                                placeholder="Cari judul pengaduan…"
                                class="w-full rounded-xl border border-slate-200 py-3 pr-4 pl-10 text-sm"
                            />
                        </div>
                        <div>
                            <label for="status" class="sr-only">Filter status</label>
                            <select
                                id="status"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 sm:w-48"
                            >
                                <option value="">Semua status</option>
                                <option value="pending">Menunggu</option>
                                <option value="proses">Sedang Diproses</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[800px] text-left text-sm">
                                <thead class="bg-slate-50 text-xs text-slate-500">
                                    <tr>
                                        <th class="px-6 py-4 font-medium">ID / Judul Pengaduan</th>
                                        <th class="px-4 py-4 font-medium">Tanggal Kejadian</th>
                                        <th class="px-4 py-4 font-medium">Tanggal Pengajuan</th>
                                        <th class="px-4 py-4 font-medium">Status</th>
                                        <th class="px-6 py-4 text-right font-medium">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="max-w-xs px-6 py-5">
                                            <p class="text-[10px] font-bold tracking-wider text-slate-400">
                                                # 00001
                                            </p>
                                            <a
                                                href="warga-detail-pengaduan.html"
                                                class="mt-1 block truncate font-semibold text-slate-800 hover:text-blue-600"
                                            >
                                                Lampu jalan mati di RT 03
                                            </a>
                                        </td>
                                        <td class="px-4 py-5 text-xs text-slate-500">25 Okt 2026</td>
                                        <td class="px-4 py-5 text-xs text-slate-500">26 Okt 2026</td>
                                        <td class="px-4 py-5">
                                            <span
                                                class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold bg-amber-50 text-amber-800 ring-1 ring-inset ring-amber-200"
                                            >
                                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                                Menunggu
                                            </span>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex justify-end gap-2">
                                                <a
                                                    href="warga-detail-pengaduan.html"
                                                    aria-label="Detail Lampu jalan mati di RT 03"
                                                    title="Detail"
                                                    class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:bg-blue-50 hover:text-blue-600"
                                                >
                                                    <svg
                                                        class="h-4 w-4 shrink-0"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        width="24"
                                                        height="24"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        aria-hidden="true"
                                                        focusable="false"
                                                    >
                                                        <path
                                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"
                                                        ></path>
                                                        <circle cx="12" cy="12" r="3"></circle>
                                                    </svg>
                                                </a>
                                                <a
                                                    href="warga-edit-pengaduan.html"
                                                    aria-label="Edit Lampu jalan mati di RT 03"
                                                    title="Edit"
                                                    class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:bg-blue-50 hover:text-blue-600"
                                                >
                                                    <svg
                                                        class="h-4 w-4 shrink-0"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        width="24"
                                                        height="24"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        aria-hidden="true"
                                                        focusable="false"
                                                    >
                                                        <path
                                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"
                                                        ></path>
                                                        <path d="m15 5 4 4"></path>
                                                    </svg>
                                                </a>
                                                <button
                                                    aria-label="Hapus Lampu jalan mati di RT 03"
                                                    title="Hapus"
                                                    class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:bg-red-50 hover:text-red-600"
                                                    type="button"
                                                >
                                                    <svg
                                                        class="h-4 w-4 shrink-0"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        width="24"
                                                        height="24"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        aria-hidden="true"
                                                        focusable="false"
                                                    >
                                                        <path d="M3 6h18"></path>
                                                        <path
                                                            d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"
                                                        ></path>
                                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                                        <line x1="10" x2="10" y1="11" y2="17"></line>
                                                        <line x1="14" x2="14" y1="11" y2="17"></line>
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="max-w-xs px-6 py-5">
                                            <p class="text-[10px] font-bold tracking-wider text-slate-400">
                                                # 00002
                                            </p>
                                            <a
                                                href="warga-detail-pengaduan-proses.html"
                                                class="mt-1 block truncate font-semibold text-slate-800 hover:text-blue-600"
                                            >
                                                Saluran air tersumbat
                                            </a>
                                        </td>
                                        <td class="px-4 py-5 text-xs text-slate-500">25 Okt 2026</td>
                                        <td class="px-4 py-5 text-xs text-slate-500">26 Okt 2026</td>
                                        <td class="px-4 py-5">
                                            <span
                                                class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200"
                                            >
                                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                                Sedang Diproses
                                            </span>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex justify-end gap-2">
                                                <a
                                                    href="warga-detail-pengaduan-proses.html"
                                                    aria-label="Detail Saluran air tersumbat"
                                                    title="Detail"
                                                    class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:bg-blue-50 hover:text-blue-600"
                                                >
                                                    <svg
                                                        class="h-4 w-4 shrink-0"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        width="24"
                                                        height="24"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        aria-hidden="true"
                                                        focusable="false"
                                                    >
                                                        <path
                                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"
                                                        ></path>
                                                        <circle cx="12" cy="12" r="3"></circle>
                                                    </svg>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="max-w-xs px-6 py-5">
                                            <p class="text-[10px] font-bold tracking-wider text-slate-400">
                                                # 00003
                                            </p>
                                            <a
                                                href="warga-detail-pengaduan-selesai.html"
                                                class="mt-1 block truncate font-semibold text-slate-800 hover:text-blue-600"
                                            >
                                                Jalan berlubang dekat sekolah
                                            </a>
                                        </td>
                                        <td class="px-4 py-5 text-xs text-slate-500">25 Okt 2026</td>
                                        <td class="px-4 py-5 text-xs text-slate-500">26 Okt 2026</td>
                                        <td class="px-4 py-5">
                                            <span
                                                class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200"
                                            >
                                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                                Selesai
                                            </span>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex justify-end gap-2">
                                                <a
                                                    href="warga-detail-pengaduan-selesai.html"
                                                    aria-label="Detail Jalan berlubang dekat sekolah"
                                                    title="Detail"
                                                    class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:bg-blue-50 hover:text-blue-600"
                                                >
                                                    <svg
                                                        class="h-4 w-4 shrink-0"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        width="24"
                                                        height="24"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        aria-hidden="true"
                                                        focusable="false"
                                                    >
                                                        <path
                                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"
                                                        ></path>
                                                        <circle cx="12" cy="12" r="3"></circle>
                                                    </svg>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="border-t border-slate-100 px-6 py-4">
                            <p class="text-xs text-slate-400">3 pengaduan</p>
                        </div>
                    </div>
                </div>

@endsection
