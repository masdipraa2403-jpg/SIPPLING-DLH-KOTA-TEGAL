const sidebar = document.getElementById('backendSidebar');
const sidebarToggle = document.getElementById('sidebarToggle');

sidebarToggle?.addEventListener('click', function () {
    sidebar.classList.toggle('collapsed');
});

function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
        button.setAttribute('aria-label', 'Sembunyikan password');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
        button.setAttribute('aria-label', 'Tampilkan password');
    }
}


/* =====================================================
   DASHBOARD SUPER ADMIN
===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    /* GRAFIK STATUS PENGADUAN */

    const statusCanvas = document.getElementById('statusPengaduanChart');

    if (statusCanvas && typeof Chart !== 'undefined') {
        const statusData = window.statusPengaduanData || {};
        const rootStyles = getComputedStyle(document.documentElement);

        const muted = rootStyles.getPropertyValue('--muted').trim();
        const warning = rootStyles.getPropertyValue('--warning').trim();
        const blue = rootStyles.getPropertyValue('--blue').trim();
        const greenLight = rootStyles.getPropertyValue('--green-light').trim();
        const danger = rootStyles.getPropertyValue('--danger').trim();

        const statusChart = new Chart(statusCanvas, {
            type: 'doughnut',

            data: {
                labels: ['Diajukan', 'Menunggu Penanganan', 'Diproses', 'Selesai', 'Ditolak'],
                datasets: [{
                    data: [
                        statusData.diajukan ?? 0,
                        statusData.menunggu_penanganan ?? 0,
                        statusData.diproses ?? 0,
                        statusData.selesai ?? 0,
                        statusData.ditolak ?? 0
                    ],
                    backgroundColor: [muted, warning, blue, greenLight, danger],
                    borderWidth: 0
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',

                plugins: {
                    legend: {
                        position: 'left',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            boxWidth: 8,
                            boxHeight: 8
                        }
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const value = context.raw ?? 0;
                                return `${context.label}: ${value} pengaduan`;
                            }
                        }
                    }
                }
            }
        });

        /* DOWNLOAD GRAFIK STATUS */

        const downloadStatusChart = document.getElementById('downloadStatusChart');

        if (downloadStatusChart) {
            downloadStatusChart.addEventListener('click', function() {
                const tahun = window.statusPengaduanTahun || new Date().getFullYear();
                const link = document.createElement('a');

                link.href = statusChart.toBase64Image('image/png', 1);
                link.download = `statistik-pengaduan-${tahun}.png`;

                link.click();
            });
        }
    }


    /* GRAFIK PENGADUAN PER BIDANG */

    const bidangCanvas = document.getElementById('bidangPengaduanChart');

    if (bidangCanvas && typeof Chart !== 'undefined') {
        const bidangLabels = window.bidangLabelsData || [];
        const bidangData = window.bidangData || [];
        const bidangTahun = window.bidangPengaduanTahun || new Date().getFullYear();

        const ctx = bidangCanvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);

        gradient.addColorStop(0, 'rgba(74, 222, 128, 0.20)');
        gradient.addColorStop(1, 'rgba(74, 222, 128, 0.00)');

        /* FORMAT LABEL BIDANG */

        const formatBidangLabel = function(label) {
            const words = String(label).split(' ');
            const lines = [];
            let currentLine = '';

            words.forEach(function(word) {
                const testLine = currentLine ? currentLine + ' ' + word : word;

                if (testLine.length > 18 && currentLine) {
                    lines.push(currentLine);
                    currentLine = word;
                } else {
                    currentLine = testLine;
                }
            });

            if (currentLine) {
                lines.push(currentLine);
            }

            return lines;
        };

        const formattedBidangLabels = bidangLabels.map(function(label) {
            return formatBidangLabel(label);
        });

        /* CHART BIDANG */

        const bidangChart = new Chart(bidangCanvas, {
            type: 'line',

            data: {
                labels: formattedBidangLabels,

                datasets: [{
                    label: 'Jumlah Pengaduan',
                    data: bidangData,
                    borderColor: '#4ADE80',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    tension: 0.35,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#14532D',
                    pointBorderWidth: 3,
                    pointRadius: 7,
                    pointHoverRadius: 9,
                    fill: true
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0,
                            color: '#94a3b8',
                            font: {
                                size: 11,
                                weight: '500'
                            }
                        },

                        grid: {
                            color: 'rgba(148, 163, 184, 0.25)',
                            borderDash: [5, 5],
                            drawBorder: false
                        },

                        border: {
                            display: false
                        }
                    },

                    x: {
                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 8,
                                weight: '500'
                            },
                            maxRotation: 0,
                            minRotation: 0,
                            autoSkip: false,
                            padding: 10
                        },

                        grid: {
                            display: false
                        },

                        border: {
                            display: false
                        }
                    }
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#14532D',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        padding: 10,
                        displayColors: false,

                        callbacks: {
                            title: function(context) {
                                if (!context.length) {
                                    return '';
                                }

                                const index = context[0].dataIndex;
                                return bidangLabels[index] || '';
                            },

                            label: function(context) {
                                return `Jumlah Pengaduan: ${context.parsed.y}`;
                            }
                        }
                    }
                }
            }
        });

        /* DOWNLOAD GRAFIK BIDANG */

        const downloadBidangChart = document.getElementById('downloadBidangChart');

        if (downloadBidangChart) {
            downloadBidangChart.addEventListener('click', function() {
                const link = document.createElement('a');

                link.href = bidangChart.toBase64Image('image/png', 1);
                link.download = `pengaduan-berdasarkan-bidang-${bidangTahun}.png`;

                link.click();
            });
        }
    }


    /* GRAFIK DASHBOARD ADMIN BIDANG */

    const bulanLabels = window.grafikBulananLabels || [];
    const bulanData = window.grafikBulananData || [];
    const bulananCanvas = document.getElementById('bulananChart');

    if (bulananCanvas && typeof Chart !== 'undefined') {
        const ctx = bulananCanvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);

        gradient.addColorStop(0, 'rgba(74, 222, 128, 0.30)');
        gradient.addColorStop(1, 'rgba(74, 222, 128, 0.02)');

        /* CHART BULANAN */

        new Chart(bulananCanvas, {
            type: 'line',

            data: {
                labels: bulanLabels,

                datasets: [{
                    label: 'Jumlah Pengaduan',
                    data: bulanData,
                    borderColor: '#4ADE80',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    tension: 0.35,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#14532D',
                    pointBorderWidth: 3,
                    pointRadius: 7,
                    pointHoverRadius: 9,
                    fill: true
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0,
                            color: '#94a3b8',
                            font: {
                                size: 11,
                                weight: '500'
                            }
                        },

                        grid: {
                            color: 'rgba(148, 163, 184, 0.25)',
                            borderDash: [5, 5],
                            drawBorder: false
                        },

                        border: {
                            display: false
                        }
                    },

                    x: {
                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 8,
                                weight: '500'
                            },
                            maxRotation: 0,
                            minRotation: 0,
                            autoSkip: false,
                            padding: 10
                        },

                        grid: {
                            display: false
                        },

                        border: {
                            display: false
                        }
                    }
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#14532D',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        padding: 10,
                        displayColors: false,

                        callbacks: {
                            title: function(context) {
                                if (!context.length) {
                                    return '';
                                }

                                return bulanLabels[context[0].dataIndex] || '';
                            },

                            label: function(context) {
                                return `Jumlah Pengaduan: ${context.parsed.y}`;
                            }
                        }
                    }
                }
            }
        });
    }


    /* GRAFIK KATEGORI */

    const kategoriCanvas = document.getElementById('kategoriChart');

    if (kategoriCanvas && typeof Chart !== 'undefined') {
        new Chart(kategoriCanvas, {
            type: 'bar',

            data: {
                labels: window.kategoriLabels || [],
                datasets: [{
                    label: 'Jumlah Pengaduan',
                    data: window.kategoriData || [],
                    backgroundColor: '#16A34A',
                    borderWidth: 0,
                    borderRadius: 8,
                    borderSkipped: false,
                    barThickness: 24,
                    maxBarThickness: 28
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        padding: 12,
                        displayColors: false,

                        callbacks: {
                            label: function(context) {
                                return ' ' + context.parsed.y + ' pengaduan';
                            }
                        }
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },

                        ticks: {
                            padding: 8
                        }
                    },

                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0,
                            padding: 8
                        },

                        grid: {
                            drawBorder: false
                        }
                    }
                }
            }
        });
    }


    /* DOWNLOAD GRAFIK */

    document.querySelectorAll('.chart-download-btn').forEach(function(button) {
        button.addEventListener('click', function() {
            const chartId = this.dataset.chart;
            const fileName = this.dataset.filename || 'grafik';

            downloadChart(chartId, fileName);
        });
    });

    const fotoInput = document.getElementById('foto');
    const filePreview = document.getElementById('filePreview');

    fotoInput.addEventListener('change', function () {
        filePreview.innerHTML = '';

        const file = this.files[0];

        if (!file) {
            return;
        }

        if (!file.type.startsWith('image/')) {
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            filePreview.innerHTML = `
                <div class="preview-item">
                    <img src="${e.target.result}" alt="Preview Foto">

                    <div class="preview-info">
                        <span>${file.name}</span>
                    </div>

                    <button type="button" class="preview-remove" id="removePreview" aria-label="Hapus foto">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            `;

            document.getElementById('removePreview').addEventListener('click', function () {
                fotoInput.value = '';
                filePreview.innerHTML = '';
            });
        };

        reader.readAsDataURL(file);
    });


});


/* FUNGSI DOWNLOAD */

function downloadChart(chartId, fileName) {
    const canvas = document.getElementById(chartId);

    if (!canvas) {
        return;
    }

    const link = document.createElement('a');
    link.download = fileName + '.png';
    link.href = canvas.toDataURL('image/png', 1);
    link.click();
}