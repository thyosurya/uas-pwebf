import QRCode from 'qrcode';

document.addEventListener('DOMContentLoaded', () => {
    // Navbar scroll contrast adjustment
    const nav = document.getElementById('site-navbar');
    if (nav) {
        const updateNav = () => {
            if (window.scrollY > 24) {
                nav.classList.add('is-scrolled');
            } else {
                nav.classList.remove('is-scrolled');
            }
        };
        updateNav();
        window.addEventListener('scroll', updateNav, { passive: true });
    }

    // Mobile navigation drawer toggle
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu-drawer');
    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Render genuine scannable QR codes on e-tickets
    document.querySelectorAll('[data-qr-value]').forEach((container) => {
        const value = container.getAttribute('data-qr-value');
        if (!value) return;

        QRCode.toString(
            value,
            {
                type: 'svg',
                width: 172,
                margin: 1,
                color: {
                    dark: '#0F1B2D',
                    light: '#FFFFFF',
                },
            },
            (err, svgString) => {
                if (!err && svgString) {
                    container.innerHTML = svgString;
                }
            }
        );
    });

    // Dynamic fare calculator on booking form
    const seatInput = document.getElementById('seat_count_input');
    const farePerSeat = document.getElementById('fare_per_seat');
    const totalFareOutput = document.getElementById('total_fare_preview');
    if (seatInput && farePerSeat && totalFareOutput) {
        const unitFare = parseInt(farePerSeat.value || '0', 10);
        const formatRupiah = (amount) =>
            'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        const updateTotal = () => {
            const seats = Math.max(1, parseInt(seatInput.value || '1', 10));
            totalFareOutput.textContent = formatRupiah(unitFare * seats);
        };

        seatInput.addEventListener('input', updateTotal);
        updateTotal();
    }

    // Interactive AJAX filter on /jadwal page
    const scheduleFilterForm = document.getElementById('schedule-ajax-filter');
    const scheduleResultsBody = document.getElementById('schedule-results-body');
    const scheduleCountLabel = document.getElementById('schedule-count-label');

    if (scheduleFilterForm && scheduleResultsBody) {
        const fetchSchedules = async () => {
            const params = new URLSearchParams(new FormData(scheduleFilterForm));
            const url = `${scheduleFilterForm.action}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    headers: {
                        Accept: 'application/json',
                    },
                });
                if (!response.ok) return;

                const data = await response.json();
                window.history.replaceState({}, '', url);

                if (scheduleCountLabel) {
                    scheduleCountLabel.textContent = `${data.count} jadwal ditemukan`;
                }

                if (data.schedules.length === 0) {
                    scheduleResultsBody.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-sm text-slate-600">
                                Tidak ada jadwal keberangkatan yang sesuai dengan filter pencarian Anda.
                            </td>
                        </tr>
                    `;
                    return;
                }

                scheduleResultsBody.innerHTML = data.schedules
                    .map((item) => {
                        const canBook = item.status === 'scheduled' && item.available_seats > 0;
                        const statusClass =
                            item.status === 'scheduled'
                                ? 'bg-teal-50 text-teal-800 border-teal-200'
                                : item.status === 'departed'
                                  ? 'bg-amber-50 text-amber-800 border-amber-200'
                                  : item.status === 'arrived'
                                    ? 'bg-slate-100 text-slate-700 border-slate-200'
                                    : 'bg-rose-50 text-rose-800 border-rose-200';

                        return `
                            <tr class="border-b border-slate-200 hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-4 font-mono text-xs text-slate-700 whitespace-nowrap">
                                    ${item.schedule_code}
                                </td>
                                <td class="px-4 py-4">
                                    <div class="font-medium text-slate-900">${item.route_code} — ${item.route_name}</div>
                                    <div class="text-xs text-slate-600 mt-0.5">${item.origin} ke ${item.destination}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-slate-700">
                                    <div>${item.category}</div>
                                    <div class="font-mono text-xs text-slate-500">${item.vehicle}</div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="font-mono text-sm font-medium text-slate-900">${item.departure_time} – ${item.arrival_time}</div>
                                    <div class="text-xs text-slate-500">${item.departure_date}</div>
                                </td>
                                <td class="px-4 py-4 font-medium text-slate-900 whitespace-nowrap">
                                    ${item.fare}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="font-mono text-sm text-slate-900">${item.available_seats} kursi</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <span class="inline-block px-2.5 py-1 text-xs font-medium border ${statusClass}">
                                            ${item.status_label}
                                        </span>
                                        ${
                                            canBook
                                                ? `<a href="${item.book_url}" class="inline-block px-3.5 py-1.5 text-xs font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">Pesan Tiket</a>`
                                                : `<span class="inline-block px-3.5 py-1.5 text-xs text-slate-400 border border-slate-200">Tutup</span>`
                                        }
                                    </div>
                                </td>
                            </tr>
                        `;
                    })
                    .join('');
            } catch (error) {
                console.error('Gagal memuat jadwal:', error);
            }
        };

        scheduleFilterForm.querySelectorAll('select, input[type="date"]').forEach((el) => {
            el.addEventListener('change', fetchSchedules);
        });

        scheduleFilterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            fetchSchedules();
        });
    }

    // Interactive SVG schematic corridor inspector on homepage
    const schematicWrapper = document.getElementById('schematic-map-wrapper');
    if (schematicWrapper) {
        let routesData = [];
        try {
            routesData = JSON.parse(schematicWrapper.getAttribute('data-routes') || '[]');
        } catch {
            routesData = [];
        }

        const codeEl = document.getElementById('schematic-route-code');
        const categoryEl = document.getElementById('schematic-route-category');
        const nameEl = document.getElementById('schematic-route-name');
        const metaEl = document.getElementById('schematic-route-meta');
        const linkEl = document.getElementById('schematic-route-link');

        const selectCorridor = (code) => {
            const match = routesData.find((r) => r.code === code) || routesData[0];
            if (!match) return;

            if (codeEl) {
                codeEl.textContent = match.code;
                codeEl.style.backgroundColor = match.corridor_color || '#0F766E';
            }
            if (categoryEl) categoryEl.textContent = match.category;
            if (nameEl) nameEl.textContent = match.name;
            if (metaEl) {
                metaEl.textContent = `${match.origin} ke ${match.destination} — ${match.formatted_fare} (${match.estimated_minutes} menit)`;
            }
            if (linkEl) linkEl.setAttribute('href', match.schedule_url);
        };

        schematicWrapper.querySelectorAll('[data-corridor-code], [data-station-route]').forEach((node) => {
            node.addEventListener('click', () => {
                const code = node.getAttribute('data-corridor-code') || node.getAttribute('data-station-route');
                if (code) selectCorridor(code);
            });
        });
    }

    // Interactive Fare & Travel Estimator on /rute
    const estimatorPanel = document.getElementById('fare-estimator-panel');
    if (estimatorPanel) {
        const routeSelect = document.getElementById('estimator_route');
        const seatsInput = document.getElementById('estimator_seats');
        const totalFareEl = document.getElementById('estimator_total_fare');
        const tripMetaEl = document.getElementById('estimator_trip_meta');
        const stopsEl = document.getElementById('estimator_stops_text');
        const bookLinkEl = document.getElementById('estimator_book_link');

        const formatRupiah = (amount) =>
            'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        const recalcEstimator = () => {
            const opt = routeSelect?.options[routeSelect.selectedIndex];
            if (!opt) return;

            const unitFare = parseInt(opt.getAttribute('data-fare') || '0', 10);
            const distance = opt.getAttribute('data-distance') || '0';
            const minutes = opt.getAttribute('data-minutes') || '0';
            const stops = opt.getAttribute('data-stops') || '';
            const scheduleUrl = opt.getAttribute('data-schedule-url') || '/jadwal';
            const seats = Math.min(10, Math.max(1, parseInt(seatsInput?.value || '1', 10)));

            if (totalFareEl) totalFareEl.textContent = formatRupiah(unitFare * seats);
            if (tripMetaEl) tripMetaEl.textContent = `${distance} km, ${minutes} menit`;
            if (stopsEl) stopsEl.textContent = stops ? `Titik singgah: ${stops}` : '';
            if (bookLinkEl) bookLinkEl.setAttribute('href', scheduleUrl);
        };

        routeSelect?.addEventListener('change', recalcEstimator);
        seatsInput?.addEventListener('input', recalcEstimator);
    }

    // Bulk checkbox selection for admin bookings table
    const bulkSelectAll = document.getElementById('bulk-select-all');
    const bulkCheckboxes = Array.from(document.querySelectorAll('.bulk-item-checkbox'));
    const bulkCountEl = document.getElementById('bulk-selected-count');
    const bulkForm = document.getElementById('bulk-bookings-form');

    if (bulkCheckboxes.length > 0 || bulkSelectAll) {
        const updateBulkState = () => {
            const checkedCount = bulkCheckboxes.filter((cb) => cb.checked).length;
            if (bulkCountEl) bulkCountEl.textContent = String(checkedCount);
            if (bulkSelectAll) {
                bulkSelectAll.checked = bulkCheckboxes.length > 0 && checkedCount === bulkCheckboxes.length;
                bulkSelectAll.indeterminate = checkedCount > 0 && checkedCount < bulkCheckboxes.length;
            }
        };

        bulkSelectAll?.addEventListener('change', () => {
            bulkCheckboxes.forEach((cb) => {
                cb.checked = bulkSelectAll.checked;
            });
            updateBulkState();
        });

        bulkCheckboxes.forEach((cb) => cb.addEventListener('change', updateBulkState));

        bulkForm?.addEventListener('submit', (e) => {
            const checkedCount = bulkCheckboxes.filter((cb) => cb.checked).length;
            if (checkedCount === 0) {
                e.preventDefault();
                alert('Pilih minimal satu transaksi tiket terlebih dahulu.');
            }
        });

        updateBulkState();
    }
});
