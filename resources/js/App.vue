<template>
    <div v-if="stats" id="dashboard" class="grid grid-cols-4 grid-rows-6 gap-4">
        <div class="col-span-2 row-span-2">
            <div class="stats h-full w-full">
                <div class="stat">
                    <div class="avatar avatar-placeholder">
                        <div class="bg-info/20 text-info size-10 rounded-full">
                            <span class="icon-[proicons--cloud] size-6"></span>
                        </div>
                    </div>
                    <div class="stat-value mb-1">{{ stats.hostname }}</div>
                    <div class="stat-title">{{ stats.uptime }}</div>
                    <div class="stat-desc">
                        <div class="flex items-center gap-2">
                            <div class="inline-grid *:[grid-area:1/1]">
                                <div :class="['status', stats.server_status === 'online' ? 'status-success' : 'status-error', 'animate-ping']"></div>
                                <div :class="['status', stats.server_status === 'online' ? 'status-success' : 'status-error']"></div>
                            </div>
                            <span>
                                {{ stats.server_status === 'online' ? 'Server is up' : 'Server is down' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-span-2 col-start-3 row-span-2">
            <div class="stats h-full w-full">
                <div class="stat">
                    <div class="avatar avatar-placeholder">
                        <div class="bg-info/20 text-info size-10 rounded-full">
                            <span class="icon-[proicons--arrow-sync-2] size-6"></span>
                        </div>
                    </div>
                    <div class="stat-value mb-1">Queue Worker</div>
                    <div class="stat-title">Process ID : {{ stats.queue_worker_active ? stats.queue_worker_id.split('\n')[0] : '' }}</div>
                    <div class="stat-desc">
                        <div class="flex items-center gap-2">
                            <div class="inline-grid *:[grid-area:1/1]">
                                <div :class="['status', stats.queue_worker_active ? 'status-success' : 'status-error', 'animate-ping']"></div>
                                <div :class="['status', stats.queue_worker_active ? 'status-success' : 'status-error']"></div>
                            </div>
                            <span>
                                {{ stats.queue_worker_active ? stats.queue_worker_raw.split('--')[0] : 'Not Active' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-span-2 row-span-2 row-start-3">
            <div class="stats w-full">
                <div class="stat">
                    <div class="avatar avatar-placeholder">
                        <div :class="['size-10 rounded-full', stats.load_percent < 50 ? 'bg-success/20 text-success' : stats.load_percent < 90 ? 'bg-warning/20 text-warning' : 'bg-error/20 text-error']">
                            <span class="icon-[proicons--computer] size-6"></span>
                        </div>
                    </div>
                    <div class="stat-value mb-1">CPU Load</div>
                    <div class="stat-title">{{ stats.load_percent }}%</div>
                    <div class="stat-desc">Core: {{ stats.core_count }}, CPU: {{ stats.cpu }}</div>
                    <div class="progress h-2" role="cpuLoad" aria-label="CPU Load" :aria-valuenow="Math.round(stats.load_percent)" aria-valuemin="0" aria-valuemax="100" :class="stats.load_percent < 50 ? 'bg-success/10' : stats.load_percent < 90 ? 'bg-warning/10' : 'bg-error/10'">
                        <div class="progress-bar" :class="stats.load_percent < 50 ? 'progress-success' : stats.load_percent < 90 ? 'progress-warning' : 'progress-error'" :style="{ width: Math.round(stats.load_percent) + '%' }"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-span-2 col-start-3 row-span-2 row-start-3">
            <div class="stats w-full">
                <div class="stat">
                    <div class="avatar avatar-placeholder">
                        <div :class="['size-10 rounded-full', (stats.memory.used_mb / stats.memory.total_mb) * 100 < 50 ? 'bg-success/20 text-success' : (stats.memory.used_mb / stats.memory.total_mb) * 100 < 90 ? 'bg-warning/20 text-warning' : 'bg-error/20 text-error']">
                            <span class="icon-[proicons--server] size-6"></span>
                        </div>
                    </div>
                    <div class="stat-value mb-1">Memory Used</div>
                    <div class="stat-title">{{ stats.memory.used_mb }} MB</div>
                    <div class="stat-desc">Total: {{ stats.memory.total_mb }} MB, Available: {{ stats.memory.available_mb }} MB</div>
                    <div class="progress h-2" role="progressbar" aria-label="Memory Usage" :aria-valuenow="Math.round((stats.memory.used_mb / stats.memory.total_mb) * 100)" aria-valuemin="0" aria-valuemax="100" :class="(stats.memory.used_mb / stats.memory.total_mb) * 100 < 50 ? 'bg-success/10' : (stats.memory.used_mb / stats.memory.total_mb) * 100 < 90 ? 'bg-warning/10' : 'bg-error/10'">
                        <div class="progress-bar" :class="(stats.memory.used_mb / stats.memory.total_mb) * 100 < 50 ? 'progress-success' : (stats.memory.used_mb / stats.memory.total_mb) * 100 < 90 ? 'progress-warning' : 'progress-error'" :style="{ width: Math.round((stats.memory.used_mb / stats.memory.total_mb) * 100) + '%' }"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-span-2 row-span-2 row-start-5">
            <div class="stats w-full">
                <div class="stat">
                    <div class="avatar avatar-placeholder">
                        <div :class="['size-10 rounded-full', (stats.swap.used_mb / stats.swap.total_mb) * 100 < 50 ? 'bg-success/20 text-success' : (stats.swap.used_mb / stats.swap.total_mb) * 100 < 90 ? 'bg-warning/20 text-warning' : 'bg-error/20 text-error']">
                            <span class="icon-[proicons--save] size-6"></span>
                        </div>
                    </div>
                    <div class="stat-value mb-1">Swap Used</div>
                    <div class="stat-title">{{ stats.swap.used_mb }} MB</div>
                    <div class="stat-desc">Total: {{ stats.swap.total_mb }} MB, Free: {{ stats.swap.free_mb }} MB</div>
                    <div class="progress h-2" role="swapUsed" aria-label="Swap Used" :aria-valuenow="Math.round((stats.swap.used_mb / stats.swap.total_mb) * 100)" aria-valuemin="0" aria-valuemax="100" :class="(stats.swap.used_mb / stats.swap.total_mb) * 100 < 50 ? 'bg-success/10' : (stats.swap.used_mb / stats.swap.total_mb) * 100 < 90 ? 'bg-warning/10' : 'bg-error/10'">
                        <div class="progress-bar" :class="(stats.swap.used_mb / stats.swap.total_mb) * 100 < 50 ? 'progress-success' : (stats.swap.used_mb / stats.swap.total_mb) * 100 < 90 ? 'progress-warning' : 'progress-error'" :style="{ width: Math.round((stats.swap.used_mb / stats.swap.total_mb) * 100) + '%' }"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-span-2 col-start-3 row-span-2 row-start-5">
            <div class="stats w-full">
                <div class="stat">
                    <div class="avatar avatar-placeholder">
                        <div :class="['size-10 rounded-full', stats.disk.use_percentage.replace('%', '') < 50 ? 'bg-success/20 text-success' : stats.disk.use_percentage.replace('%', '') < 90 ? 'bg-warning/20 text-warning' : 'bg-error/20 text-error']">
                            <span class="icon-[proicons--database] size-6"></span>
                        </div>
                    </div>
                    <div class="stat-value mb-1">Disk Usage</div>
                    <div class="stat-title">{{ stats.disk.used }} / {{ stats.disk.total }}</div>
                    <div class="stat-desc">Available: {{ stats.disk.available }}, Used: {{ stats.disk.use_percentage }}</div>
                    <div class="progress h-2" role="progressbar" aria-label="Disk Usage" :aria-valuenow="Math.round(stats.disk.use_percentage.replace('%', ''))" aria-valuemin="0" aria-valuemax="100" :class="stats.disk.use_percentage.replace('%', '') < 50 ? 'bg-success/10' : stats.disk.use_percentage.replace('%', '') < 90 ? 'bg-warning/10' : 'bg-error/10'">
                        <div class="progress-bar" :class="stats.disk.use_percentage.replace('%', '') < 50 ? 'progress-success' : stats.disk.use_percentage.replace('%', '') < 90 ? 'progress-warning' : 'progress-error'" :style="{ width: Math.round(stats.disk.use_percentage.replace('%', '')) + '%' }"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div v-if="!stats" class="grid grid-cols-4 grid-rows-6 gap-4">
        <div class="col-span-2 row-span-2">
            <div class="skeleton skeleton-animated h-40 w-full"></div>
        </div>
        <div class="col-span-2 col-start-3 row-span-2">
            <div class="skeleton skeleton-animated h-40 w-full"></div>
        </div>
        <div class="col-span-2 row-span-2 row-start-3">
            <div class="skeleton skeleton-animated h-40 w-full"></div>
        </div>
        <div class="col-span-2 col-start-3 row-span-2 row-start-3">
            <div class="skeleton skeleton-animated h-40 w-full"></div>
        </div>
        <div class="col-span-2 row-span-2 row-start-5">
            <div class="skeleton skeleton-animated h-40 w-full"></div>
        </div>
        <div class="col-span-2 col-start-3 row-span-2 row-start-5">
            <div class="skeleton skeleton-animated h-40 w-full"></div>
        </div>
    </div>

    <div id="report" class="mt-4">
        <div
            id="datatable-filter"
            class="bg-base-100 --prevent-on-load-init shadow-base-300/20 flex flex-col rounded-md shadow-sm"
            data-datatable='{
                "pageLength": 5,
                "pagingOptions": {
                    "pageBtnClasses": "btn btn-text btn-circle btn-sm"
                },  
                "selecting": true,
                "language": {
                    "zeroRecords": "<div class=\"py-10 px-5 flex flex-col justify-center items-center text-center\"><span class=\"icon-[tabler--search] shrink-0 size-6 text-base-content\"></span><div class=\"max-w-sm mx-auto\"><p class=\"mt-2 text-sm text-base-content/80\">No search results</p></div></div>"
                }
            }'
        >
            <div class="border-base-content/25 flex items-center gap-3 border-b px-5 py-3">
                <div class="input input-sm max-w-60">
                    <span class="icon-[tabler--search] text-base-content/80 my-auto me-3 size-4 shrink-0"></span>
                    <label class="sr-only" for="filter-search"></label>
                    <input type="search" class="grow" placeholder="Search for items" id="filter-search" data-datatable-search="" />
                </div>
                <div class="flex flex-1 items-center justify-end gap-3">
                    <!-- Select -->
                    <select
                        data-select='{
                            "placeholder": "Select option...",
                            "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
                            "toggleClasses": "advance-select-toggle advance-select-sm",
                            "dropdownClasses": "advance-select-menu w-24 max-sm:w-16",
                            "optionClasses": "advance-select-option selected:select-active",
                            "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"icon-[tabler--check] shrink-0 size-3 text-primary hidden selected:block \"></span></div>",
                            "extraMarkup": "<span class=\"icon-[tabler--caret-up-down] shrink-0 size-4 text-base-content absolute top-1/2 end-2 -translate-y-1/2 \"></span>"
                        }'
                        class="hidden"
                        data-datatable-page-entities=""
                    >
                        <option value="5" selected="">5</option>
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="30">30</option>
                        <option value="40">40</option>
                        <option value="50">50</option>
                    </select>
                    <!-- End Select -->
                    <select
                        data-select='{
                            "placeholder": "Select option...",
                            "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
                            "toggleClasses": "advance-select-toggle advance-select-sm max-sm:w-20 w-36",
                            "dropdownClasses": "advance-select-menu max-sm:w-28 w-full",
                            "optionClasses": "advance-select-option selected:select-active",
                            "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"icon-[tabler--check] shrink-0 size-3 text-primary hidden selected:block \"></span></div>",
                            "extraMarkup": "<span class=\"icon-[tabler--caret-up-down] shrink-0 size-4 text-base-content absolute top-1/2 end-2 -translate-y-1/2 \"></span>"
                        }'
                        class="hidden"
                        id="select-status"
                    >
                        <option value="all">All</option>
                        <option value="Y">Verified</option>
                        <option value="N">Not Verified</option>
                    </select>
                </div>
            </div>
            <div class="overflow-x-auto">
                <div class="inline-block min-w-full align-middle">
                    <div class="overflow-hidden">
                        <table class="table min-w-full">
                            <thead>
                                <tr>
                                    <th scope="col" class="group w-fit">
                                        <div class="flex items-center justify-between">
                                            ID
                                            <span class="icon-[tabler--chevron-up] datatable-ordering-asc:block hidden"></span>
                                            <span class="icon-[tabler--chevron-down] datatable-ordering-desc:block hidden"></span>
                                        </div>
                                    </th>
                                    <th scope="col" class="group w-fit">
                                        <div class="flex items-center justify-between">
                                            Name
                                            <span class="icon-[tabler--chevron-up] datatable-ordering-asc:block hidden"></span>
                                            <span class="icon-[tabler--chevron-down] datatable-ordering-desc:block hidden"></span>
                                        </div>
                                    </th>
                                    <th scope="col" class="group w-fit">
                                        <div class="flex items-center justify-between">
                                            Email
                                            <span class="icon-[tabler--chevron-up] datatable-ordering-asc:block hidden"></span>
                                            <span class="icon-[tabler--chevron-down] datatable-ordering-desc:block hidden"></span>
                                        </div>
                                    </th>
                                    <th scope="col" class="group w-fit">
                                        <div class="flex items-center justify-between">
                                            Created at
                                            <span class="icon-[tabler--chevron-up] datatable-ordering-asc:block hidden"></span>
                                            <span class="icon-[tabler--chevron-down] datatable-ordering-desc:block hidden"></span>
                                        </div>
                                    </th>
                                    <th scope="col" class="group w-fit">
                                        <div class="flex items-center justify-between">
                                            Updated at
                                            <span class="icon-[tabler--chevron-up] datatable-ordering-asc:block hidden"></span>
                                            <span class="icon-[tabler--chevron-down] datatable-ordering-desc:block hidden"></span>
                                        </div>
                                    </th>
                                    <th scope="col" class="group w-fit">
                                        <div class="flex items-center justify-between">
                                            Email Verified
                                            <span class="icon-[tabler--chevron-up] datatable-ordering-asc:block hidden"></span>
                                            <span class="icon-[tabler--chevron-down] datatable-ordering-desc:block hidden"></span>
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>

            <div class="border-base-content/25 flex items-center justify-between gap-3 border-t p-3 max-md:flex-wrap max-md:justify-center">
                <div class="text-base-content/80 text-sm" data-datatable-info="">
                    Showing
                    <span data-datatable-info-from="1"></span>
                    to
                    <span data-datatable-info-to="30"></span>
                    of
                    <span data-datatable-info-length="50"></span>
                    data
                </div>
                <div class="flex hidden items-center space-x-1" data-datatable-paging="">
                    <button type="button" class="btn btn-text btn-circle btn-sm" data-datatable-paging-prev="">
                        <span aria-hidden="true">«</span>
                        <span class="sr-only">Previous</span>
                    </button>
                    <div class="[&>.active]:text-bg-soft-primary flex items-center space-x-1" data-datatable-paging-pages=""></div>
                    <button type="button" class="btn btn-text btn-circle btn-sm" data-datatable-paging-next="">
                        <span class="sr-only">Next</span>
                        <span aria-hidden="true">»</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { Notyf } from 'notyf'
import '../js/echo.js'
import 'notyf/notyf.min.css'

export default {
    data() {
        return {
            stats: null,
            offlineTimer: null,
            data: [],
        }
    },

    mounted() {
        const notyf = new Notyf({
            duration: 3000,
            position: {
                x: 'right',
                y: 'top',
            },
            types: [
                {
                    type: 'primary',
                    background: 'var(--color-primary)',
                    icon: { className: 'icon-[tabler--circle-check] !text-primary', tagName: 'i' },
                    text: '',
                    color: 'white',
                },
            ],
        })

        window.addEventListener('load', () => {
            const available = document.querySelector('#select-status')
            const { dataTable } = new HSDataTable('#datatable-filter', {
                ajax: {
                    url: 'api/users',
                    dataSrc: function (json) {
                        return Array.isArray(json) ? json : json.data || []
                    },
                },
                columns: [
                    { data: 'id', class: 'text-base-content/80' },
                    { data: 'name', class: 'text-base-content/80' },
                    { data: 'email', class: 'text-base-content/80' },
                    { data: 'created_at', class: 'text-base-content/80' },
                    { data: 'updated_at', class: 'text-base-content/80' },
                    {
                        data: 'status',
                        class: 'text-center',
                        render(data, type, row) {
                            if (data === 'Y') {
                                return '<span class="icon-[proicons--checkmark-starburst] size-5 badge badge-soft badge-accent badge-sm"></span>'
                            }
                            return '<span class="icon-[proicons--cancel-octagon] size-5 badge badge-soft badge-error badge-sm">Not Verified</span>'
                        },
                    },
                ],
            })

            dataTable.search.fixed('status', (searchStr, data, index) => {
                const isAvaiable = available.value === 'all' ? '' : available.value
                const parser = new DOMParser()
                const name = parser.parseFromString(data.status, 'text/html').body.textContent.trim()

                return isAvaiable === name || isAvaiable === ''
            })
            available.addEventListener('change', () => dataTable.draw())

            notyf.success('This windows fully loaded!')
        })

        window.Echo.channel('notification').listen('.server.status', (e) => {
            this.stats = e.stats
            notyf.success('Received event!')
            this.setOfflineTimeout()
        })
        this.setOfflineTimeout()
    },

    methods: {
        setOfflineTimeout() {
            const notyf = new Notyf({
                duration: 3000,
                position: {
                    x: 'right',
                    y: 'top',
                },
                types: [
                    {
                        type: 'primary',
                        background: 'var(--color-primary)',
                        icon: { className: 'icon-[tabler--circle-check] !text-primary', tagName: 'i' },
                        text: '',
                        color: 'white',
                    },
                ],
            })

            if (this.offlineTimer) clearTimeout(this.offlineTimer)
            this.offlineTimer = setTimeout(() => {
                if (this.stats) {
                    this.stats.server_status = 'offline'
                    this.stats.queue_worker_active = false
                    notyf.error('Lost Connection!')
                }
            }, 15000) // 15 detik tanpa update = offline
        },
    },

    beforeDestroy() {
        if (this.offlineTimer) clearTimeout(this.offlineTimer)
    },
}
</script>
