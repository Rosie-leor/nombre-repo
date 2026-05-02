
const chartInstances = [];

async function actualizarGrafica() {

    // Recolectamos filtros (si están vacíos, el controlador enviará datos por defecto)
    const filtros = {
        semestre: document.getElementById('semestre')?.value || '',
        carrera: document.getElementById('carrera')?.value || '',
        sede: document.getElementById('sede')?.value || '',
        grupo: document.getElementById('grupo')?.value || ''
    };

    try {
        const response = await fetch('?m=graficas&a=obtenerDatosFiltrados', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(filtros)
        });

        const data = await response.json();

        renderizarGraficas(data, filtros); // Pasamos los filtros para determinar el estilo
    } catch (error) {
        console.error("Error al cargar la gráfica inicial:", error);
    }
}

// 2. EL PUENTE: Escuchamos cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    // Llamada automática al cargar la página por primera vez
    actualizarGrafica();

    // También asignamos el evento al botón de búsqueda para filtrados manuales
    const btnBuscar = document.getElementById('btn-buscar');
    if (btnBuscar) {
        btnBuscar.addEventListener('click', actualizarGrafica);
    }

    // Botón para restablecer filtros al estado inicial
    const btnReset = document.getElementById('btn-reset');
    if (btnReset) {
        btnReset.addEventListener('click', () => {
            const formFiltro = document.getElementById('form-filtro') || document.querySelector('.form-filtro');
            if (formFiltro) {
                formFiltro.reset();
            }
            actualizarGrafica();
        });
    }

    window.addEventListener('resize', () => {
        chartInstances.forEach((chart) => {
            if (chart && typeof chart.resize === 'function') {
                chart.resize();
            }
        });
    });
});

function renderizarGraficas(data, filtros) {
    const contenedor = document.getElementById('contenedor-graficas');

    // 1. Limpiar el contenedor y destruir instancias previas si existen
    chartInstances.forEach((chart) => chart.destroy());
    chartInstances.length = 0;
    contenedor.innerHTML = '';

    // Determinar el estilo basado en el filtro activo
    let estilo = {
        type: 'bar',
        backgroundColor: 'rgba(54, 162, 235, 0.6)',
        borderColor: 'rgba(54, 162, 235, 1)'
    };

    if (filtros.semestre) {
        estilo = {
            type: 'bar',
            backgroundColor: 'rgba(135, 0, 254, 0.6)',
            borderColor: 'rgb(179, 1, 210)'
        };
    } else if (filtros.carrera) {
        estilo = {
            type: 'doughnut',
            backgroundColor: 'rgba(255, 99, 132, 0.6)',
            borderColor: 'rgba(255, 99, 132, 1)'
        };
    } else if (filtros.sede) {
        estilo = {
            type: 'bar',
            backgroundColor: 'rgba(75, 192, 192, 0.6)',
            borderColor: 'rgba(75, 192, 192, 1)'
        };
    } else if (filtros.grupo) {
        estilo = {
            type: 'line',
            backgroundColor: [
                'rgba(153, 102, 255, 0.6)',
                'rgba(255, 159, 64, 0.6)',
                'rgba(255, 205, 86, 0.6)',
                'rgba(201, 203, 207, 0.6)'
            ],
            borderColor: [
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(255, 205, 86, 1)',
                'rgba(201, 203, 207, 1)'
            ]
        };
    }

    // 2. data ahora es un Array, por lo que forEach funcionará sin errores
    data.forEach((graficaData, index) => {
        // Creamos un ID único para cada canvas
        const canvasId = `grafica-canvas-${index}`;

        // Creamos la estructura HTML para la gráfica (usando clases de tu interfaz)
        const card = document.createElement('div');
        card.className = 'card mb-4 p-3 shadow-sm'; // Ajusta a tu estilo visual
        card.innerHTML = `
    <h5>${graficaData.titulo}</h5>
    <div class="chart-container" style="position: relative; height:40vh; width:100%; max-width:100%;">
        <canvas id="${canvasId}" style="width:100%; height:100%;"></canvas>
    </div>
    `;

        contenedor.appendChild(card);

        // 3. Inicializamos Chart.js en el nuevo canvas
        const ctx = document.getElementById(canvasId).getContext('2d');
        const chart = new Chart(ctx, {
            type: estilo.type, // El estilo debe venir del filtro aplicado
            data: {
                labels: graficaData.etiquetas,
                datasets: [{
                    label: 'Cantidad',
                    data: graficaData.valores,
                    backgroundColor: estilo.backgroundColor,
                    borderColor: estilo.borderColor,
                    borderWidth: 1,
                    fill: estilo.type === 'line' // Llenar el área bajo la línea para que se vea el color
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: estilo.type === 'bar' || estilo.type === 'line' ? {
                    x: {
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45
                        }
                    },
                    y: { beginAtZero: true }
                } : {} // Para doughnut, no hay scales
            }
        });
        chartInstances.push(chart);
    });
}