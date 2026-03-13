document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('chatbot-container');
    container.innerHTML = `
    <div id="chatbot" class="chatbot-hidden">
        <div id="chat-header">
            <i class="bi bi-building"></i> Asistente de Hoteles
            <button id="close-btn">×</button>
        </div>
        <div id="chat-window"><div id="messages"></div></div>
        <div id="input-area">
            <input type="text" id="user-input" placeholder="Escribe aquí..." disabled />
            <button id="send-btn" disabled>
                <i class="bi bi-send"></i> Enviar
            </button>
        </div>
    </div>
    <button id="bot-icon" title="Abrir Chatbot">
        <i class="bi bi-building-fill"></i>
    </button>
`;

    const chatBot = document.getElementById('chatbot');
    const botIcon = document.getElementById('bot-icon');
    const closeBtn = document.getElementById('close-btn');
    const messages = document.getElementById('messages');
    let serviciosSeleccionados = new Set();

    // Mostrar/ocultar chatbot
    botIcon.onclick = () => {
        chatBot.classList.remove('chatbot-hidden');
        botIcon.style.display = 'none';
        startGreeting();
    };
    closeBtn.onclick = () => {
        chatBot.classList.add('chatbot-hidden');
        botIcon.style.display = 'block';
        clearMessages();
    };

    // Utilidades
    function addMessage(sender, text, html = false) {
        const msg = document.createElement('div');
        msg.className = `message ${sender}`;
        if (html) msg.innerHTML = text;
        else msg.textContent = text;
        messages.appendChild(msg);
        messages.scrollTop = messages.scrollHeight;
    }

    function showLoader() {
        const loaderHTML = `
            <div class="message bot loader-message" id="loader">
                <div class="loader"></div> Cargando...
            </div>`;
        messages.insertAdjacentHTML('beforeend', loaderHTML);
        messages.scrollTop = messages.scrollHeight;
    }

    function hideLoader() {
        const loader = document.getElementById('loader');
        if (loader) loader.remove();
    }

    function clearMessages() {
        messages.innerHTML = '';
    }

    // Inicio de conversación
    function startGreeting() {
        clearMessages();
        fetch('../../controllers/chatbotController.php?action=usuario')
            .then(r => r.json())
            .then(data => {
                const nombre = data.nombre;
                addMessage('bot', nombre ? `👋 Hola ${nombre}, ¿en qué puedo ayudarte?` : '👋 Hola, ¿en qué puedo ayudarte?');
                addMessage('bot', `
                    <div class="quick-buttons">
                        <button class="quick-btn" id="btn-ver-hoteles">🏨 Ver Hoteles</button>
                        <button class="quick-btn" id="btn-servicios">🛎️ Filtrar por Servicios</button>
                        <button class="quick-btn" id="btn-lugares-turisticos">🏞️ Lugares Turísticos</button>
                    </div>`, true);

                setTimeout(() => {
                    document.getElementById('btn-ver-hoteles').onclick = () => loadHoteles();
                    document.getElementById('btn-servicios').onclick = () => loadServicios();
                    document.getElementById('btn-lugares-turisticos').onclick = () => loadLugaresTuristicos();
                }, 100);
            })
            .catch(() => addMessage('bot', '👋 Hola...'));
    }

    // Mostrar servicios con selección múltiple
    async function loadServicios() {
        serviciosSeleccionados.clear();
        showLoader();
        try {
            const res = await fetch('../../controllers/chatbotController.php?action=servicios');
            const j = await res.json();
            hideLoader();
            if (j.status === 'ok') {
                const botones = j.data.map(s => `
                    <button class="btn-servicio" data-id="${s.id_servicio}">
                        <span class="tick" style="display:none">✅</span> ${s.nombre}
                    </button>`).join('');
                addMessage('bot', `
                    <div class="quick-list">${botones}</div><br/>
                    <button id="btn-confirm-serv">🔍 Filtrar hoteles</button>`, true);

                document.querySelectorAll('.btn-servicio').forEach(b => {
                    b.onclick = () => {
                        const id = b.dataset.id;
                        const tick = b.querySelector('.tick');
                        if (serviciosSeleccionados.has(id)) {
                            serviciosSeleccionados.delete(id);
                            tick.style.display = 'none';
                        } else {
                            serviciosSeleccionados.add(id);
                            tick.style.display = 'inline';
                        }
                    };
                });

                document.getElementById('btn-confirm-serv').onclick = () => {
                    if (serviciosSeleccionados.size === 0) {
                        addMessage('bot', '❌ Selecciona al menos un servicio.');
                    } else {
                        loadHotelesPorServicios(Array.from(serviciosSeleccionados));
                    }
                };
            } else {
                addMessage('bot', '❌ No se pudieron cargar los servicios.');
            }
        } catch {
            hideLoader();
            addMessage('bot', '❌ Error al conectar con servicios.');
        }
    }

    // Filtrar hoteles por múltiples servicios
    async function loadHotelesPorServicios(ids) {
        showLoader();
        try {
            const res = await fetch(`../../controllers/chatbotController.php?action=filtrar_servicio&ids=${ids.join(',')}`);
            const j = await res.json();
            hideLoader();
            if (j.status === 'ok') {
                createHotelesCarousel(j.data);
            } else {
                addMessage('bot', '❌ No hay hoteles que cumplan todos los servicios seleccionados.');
            }
        } catch {
            hideLoader();
            addMessage('bot', '❌ Error al filtrar hoteles.');
        }
    }

    // Mostrar lista de hoteles
    async function loadHoteles() {
        showLoader();
        try {
            const res = await fetch('../../controllers/chatbotController.php?action=hoteles');
            const data = await res.json();
            hideLoader();
            if (data.status === 'ok') {
                createHotelesCarousel(data.data);
            } else {
                addMessage('bot', '❌ Error al cargar hoteles.');
            }
        } catch {
            hideLoader();
            addMessage('bot', '❌ Error de conexión.');
        }
    }

    // Mostrar hoteles en carrusel
    function createHotelesCarousel(hoteles) {
        if (hoteles.length === 0) return addMessage('bot', 'No hay hoteles disponibles.');

        let html = '<div class="carousel-container hoteles-container"><div class="carousel">';
        hoteles.forEach(hotel => {
            const servicios = hotel.servicios?.length
                ? '<ul>' + hotel.servicios.map(s => `<li>✅ ${s}</li>`).join('') + '</ul>'
                : '<p><i>No hay servicios registrados</i></p>';

            html += `
                <div class="carousel-card" data-id="${hotel.id_hotel}">
                    <img src="${hotel.imagen}" alt="${hotel.nombre}" />
                    <h4>${hotel.nombre}</h4>
                    <p>${hotel.comunidad}</p>
                    <p><b>Desde:</b> $${hotel.precio_usd} / Bs ${hotel.precio_bs}</p>
                    <details><summary>🛎️ Ver servicios</summary>${servicios}</details>
                    <button class="btn-ver-habitaciones" data-id="${hotel.id_hotel}">Ver Habitaciones</button>
                </div>`;
        });
        html += '</div></div>';
        addMessage('bot', html, true);

        document.querySelectorAll('.btn-ver-habitaciones').forEach(btn => {
            btn.onclick = () => loadHabitaciones(btn.dataset.id);
        });
    }

    // Cargar habitaciones de un hotel
    async function loadHabitaciones(idHotel) {
        showLoader();
        try {
            const res = await fetch(`../../controllers/chatbotController.php?action=habitaciones&id_hotel=${idHotel}`);
            const data = await res.json();
            hideLoader();
            if (data.status === 'ok') {
                createHabitacionesList(data.data);
            } else {
                addMessage('bot', '❌ Error al cargar habitaciones.');
            }
        } catch {
            hideLoader();
            addMessage('bot', '❌ Error al conectar con habitaciones.');
        }
    }

    async function loadHabitacionesLibres() {
        showLoader();
        try {
            const res = await fetch('../../controllers/chatbotController.php?action=habitaciones_libres');
            const data = await res.json();
            hideLoader();
            if (data.status === 'ok') {
                mostrarHabitacionesLibres(data.data);
            } else {
                addMessage('bot', '❌ No hay habitaciones libres disponibles en este momento.');
            }
        } catch {
            hideLoader();
            addMessage('bot', '❌ Error al cargar habitaciones.');
        }
    }

    // Mostrar habitaciones
    function createHabitacionesList(habs) {
        if (habs.length === 0) return addMessage('bot', 'No hay habitaciones disponibles.');

        let html = '<div class="carousel-container habitaciones-container"><div class="carousel">';
        habs.forEach(hab => {
            html += `
                <div class="carousel-card">
                    <img src="${hab.imagen}" alt="Habitación ${hab.numero_habitacion}" />
                    <h5>Habitación ${hab.numero_habitacion}</h5>
                    <p><b>Precio:</b> $${hab.precio_usd} / Bs ${hab.precio_bs}</p>
                    <p><b>Piso:</b> ${hab.piso}</p>
                    <p><b>Capacidad:</b> ${hab.capacidad_personas} personas</p>
                    <button class="btn-reservar" data-id="${hab.id_habitacion}">Reservar</button>
                </div>`;
        });
        html += '</div></div>';
        addMessage('bot', html, true);

        document.querySelectorAll('.btn-reservar').forEach(btn => {
            btn.onclick = () => startReserva(btn.dataset.id);
        });
    }

    // Iniciar proceso de reserva
    function startReserva(idHabitacion) {
        const html = `
            <div class="reserva-form">
                <p>🗓️ Selecciona fechas para tu reserva:</p>
                <label>Inicio: <input type="date" id="fecha-inicio" /></label><br/>
                <label>Fin: <input type="date" id="fecha-fin" /></label><br/>
                <button id="confirmar-reserva" data-id="${idHabitacion}">Confirmar Reserva</button>
            </div>`;
        addMessage('bot', html, true);

        setTimeout(() => {
            document.getElementById('confirmar-reserva').onclick = async () => {
                const inicio = document.getElementById('fecha-inicio').value;
                const fin = document.getElementById('fecha-fin').value;

                if (!inicio || !fin || fin <= inicio) {
                    addMessage('bot', '❌ Ingresa fechas válidas.');
                    return;
                }

                showLoader();
                try {
                    const res = await fetch('../../controllers/chatbotController.php?action=reservar', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            id_habitacion: idHabitacion,
                            fecha_inicio: inicio,
                            fecha_fin: fin
                        })
                    });
                    const data = await res.json();
                    hideLoader();

                    if (data.status === 'ok') {
                        addMessage('bot', '✅ Reserva realizada con éxito.');
                        if (data.codigo_pago) {
                            addMessage('bot', `
                                💵 Tu código de <b>pago físico</b> es: 
                                <div class="codigo-pago"><strong>${data.codigo_pago}</strong></div>
                                Preséntalo en recepción para pagar.`, true);
                        }
                    } else {
                        addMessage('bot', `❌ Error: ${data.message}`);
                    }
                } catch {
                    hideLoader();
                    addMessage('bot', '❌ Error de conexión.');
                }
            };
        }, 100);
    }

    // Mostrar lugares turísticos
    async function loadLugaresTuristicos() {
        showLoader();
        try {
            const res = await fetch('../../controllers/chatbotController.php?action=lugares_turisticos');
            const data = await res.json();
            hideLoader();
            if (data.status === 'ok') {
                createLugaresCarousel(data.data);
            } else {
                addMessage('bot', '❌ No se pudieron cargar los lugares turísticos.');
            }
        } catch {
            hideLoader();
            addMessage('bot', '❌ Error al cargar lugares turísticos.');
        }
    }

    // Mostrar lugares en carrusel con mapa
    function createLugaresCarousel(lugares) {
        let html = '<div class="carousel-container lugares-container"><div class="carousel">';
        
        lugares.forEach(lugar => {
            html += `
                <div class="carousel-card">
                    <h4>${lugar.nombre}</h4>
                    <p>${lugar.descripcion}</p>
                    <div class="map-container" id="map-${lugares.indexOf(lugar)}" 
                         data-lat="${lugar.latitud}" 
                         data-lon="${lugar.longitud}"
                         style="height: 150px; width: 100%;"></div>
                    <button class="btn-ver-mapa" data-lat="${lugar.latitud}" data-lon="${lugar.longitud}">
                        🗺️ Ver en mapa completo
                    </button>
                </div>`;
        });
        
        html += '</div></div>';
        addMessage('bot', html, true);

        // Inicializar mapas pequeños después de que se rendericen
        setTimeout(() => {
            document.querySelectorAll('.map-container').forEach(container => {
                const lat = parseFloat(container.dataset.lat);
                const lon = parseFloat(container.dataset.lon);
                
                const map = L.map(container).setView([lat, lon], 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);
                
                L.marker([lat, lon]).addTo(map)
                    .bindPopup(container.parentElement.querySelector('h4').textContent);
            });
        }, 100);

        // Configurar botones para ver mapa completo
        document.querySelectorAll('.btn-ver-mapa').forEach(btn => {
            btn.onclick = () => showFullMap(parseFloat(btn.dataset.lat), parseFloat(btn.dataset.lon));
        });
    }

    // Mostrar mapa completo
    function showFullMap(lat, lon) {
        const html = `
            <div id="full-map-container" style="height: 400px; width: 100%;"></div>
            <button id="close-full-map" style="margin-top: 10px;">Cerrar mapa</button>
        `;
        addMessage('bot', html, true);
        
        setTimeout(() => {
            const map = L.map('full-map-container').setView([lat, lon], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            L.marker([lat, lon]).addTo(map)
                .bindPopup(`Ubicación: ${lat.toFixed(4)}, ${lon.toFixed(4)}`)
                .openPopup();
            
            document.getElementById('close-full-map').onclick = () => {
                document.getElementById('full-map-container').remove();
                document.getElementById('close-full-map').remove();
            };
        }, 100);
    }

    // Activar entrada de texto
    const inputUser = document.getElementById('user-input');
    const btnSend = document.getElementById('send-btn');
    inputUser.disabled = false;
    btnSend.disabled = false;

    // Enviar mensaje con botón
    btnSend.onclick = enviarMensaje;

    // Enviar mensaje con tecla Enter
    inputUser.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') enviarMensaje();
    });

    function enviarMensaje() {
        const texto = inputUser.value.trim();
        if (!texto) return;

        addMessage('user', texto);
        inputUser.value = '';
        procesarEntradaUsuario(texto.toLowerCase());
    }

    function procesarEntradaUsuario(texto) {
        if (texto.includes("lugares turísticos") || texto.includes("sitios turisticos") || 
            texto.includes("que visitar") || texto.includes("atracciones")) {
            loadLugaresTuristicos();
            return;
        }

        if (texto.includes("quiero hacer una reserva") || texto.includes("reservar") || texto.includes("hacer reserva")) {
            pedirFechasReserva();
            return;
        }

        const comunidad = detectarComunidad(texto);
        const tipoHotel = detectarTipoHotel(texto);

        // Caso: hoteles en la isla del sol (sin comunidad específica)
        if (texto.includes("isla del sol") && !comunidad && !tipoHotel) {
            addMessage('bot', `
            🌄 ¿De qué comunidad deseas ver hoteles?
            <div class="quick-buttons">
                <button class="quick-btn" onclick="procesarEntradaUsuario('challa')">Challa</button>
                <button class="quick-btn" onclick="procesarEntradaUsuario('yumani')">Yumani</button>
                <button class="quick-btn" onclick="procesarEntradaUsuario('challapampa')">Challapampa</button>
            </div>
        `, true);
            return;
        }

        // Caso: tipo de hotel + isla del sol (sin comunidad específica)
        if (tipoHotel && texto.includes("isla del sol") && !comunidad) {
            buscarHotelesPorTipo(tipoHotel);
            return;
        }

        // Caso: comunidad + tipo
        if (comunidad && tipoHotel) {
            buscarHotelesPorTipoYComunidad(tipoHotel, comunidad);
            return;
        }

        // Caso: solo comunidad
        if (comunidad) {
            buscarHotelesPorComunidad(comunidad);
            return;
        }

        // Caso: solo tipo
        if (tipoHotel) {
            buscarHotelesPorTipo(tipoHotel);
            return;
        }

        // No se entendió
        addMessage('bot', `
        😕 Lo siento, aún no entiendo lo que me dijiste, pero muy pronto lo entenderé.
        <br>👉 Mientras tanto, puedo ayudarte a:
        <div class="quick-buttons">
            <button class="quick-btn" id="btn-ver-hoteles-alt">🏨 Ver Hoteles</button>
            <button class="quick-btn" id="btn-servicios-alt">🛎️ Filtrar por Servicios</button>
            <button class="quick-btn" id="btn-lugares-turisticos-alt">🏞️ Lugares Turísticos</button>
        </div>
    `, true);

        setTimeout(() => {
            document.getElementById('btn-ver-hoteles-alt').onclick = () => loadHoteles();
            document.getElementById('btn-servicios-alt').onclick = () => loadServicios();
            document.getElementById('btn-lugares-turisticos-alt').onclick = () => loadLugaresTuristicos();
        }, 100);
    }

    function pedirFechasReserva() {
        addMessage('bot', `
        📅 Para realizar una reserva, primero selecciona una habitación libre:
        <br><button class="quick-btn" onclick="loadHabitacionesLibres()">Ver habitaciones disponibles</button>
    `, true);
    }

    function detectarComunidad(texto) {
        const patterns = [
            { nombre: 'challa', keywords: ['challa', 'alojamiento en challa', 'dormir en challa', 'quiero ir a challa', 'hospedaje en challa'] },
            { nombre: 'yumani', keywords: ['yumani', 'alojamiento en yumani', 'dormir en yumani', 'quiero ir a yumani', 'hospedaje en yumani'] },
            { nombre: 'challapampa', keywords: ['challapampa', 'alojamiento en challapampa', 'dormir en challapampa', 'quiero ir a challapampa', 'hospedaje en challapampa'] }
        ];

        for (const comunidad of patterns) {
            for (const keyword of comunidad.keywords) {
                if (texto.includes(keyword)) return comunidad.nombre;
            }
        }

        return null;
    }

    function buscarHotelesPorComunidad(nombreComunidad) {
        showLoader();
        fetch(`../../controllers/chatbotController.php?action=buscar_comunidad&comunidad=${encodeURIComponent(nombreComunidad)}`)
            .then(r => r.json())
            .then(data => {
                hideLoader();
                if (data.status === 'ok') {
                    createHotelesCarousel(data.data);
                } else {
                    addMessage('bot', '❌ No se encontraron hoteles en esa comunidad.');
                }
            })
            .catch(() => {
                hideLoader();
                addMessage('bot', '❌ Error al buscar hoteles por comunidad.');
            });
    }

    function detectarTipoHotel(texto) {
        const tipos = [
            { nombre: 'Hostal', keywords: ['hostal', 'hostales'] },
            { nombre: 'Hotel', keywords: ['hotel', 'hoteles'] },
            { nombre: 'Alojamiento', keywords: ['alojamiento', 'alojamientos'] },
            { nombre: 'Residencia', keywords: ['residencia', 'residencias'] }
        ];

        texto = texto.toLowerCase();

        for (const tipo of tipos) {
            for (const palabra of tipo.keywords) {
                if (texto.includes(palabra)) {
                    return tipo.nombre;
                }
            }
        }

        return null;
    }

    function buscarHotelesPorTipo(tipoHotel) {
        showLoader();
        fetch(`../../controllers/chatbotController.php?action=buscar_tipo&tipo=${encodeURIComponent(tipoHotel)}`)
            .then(r => r.json())
            .then(data => {
                hideLoader();
                if (data.status === 'ok') {
                    createHotelesCarousel(data.data);
                } else {
                    addMessage('bot', '❌ No se encontraron hoteles de ese tipo.');
                }
            })
            .catch(() => {
                hideLoader();
                addMessage('bot', '❌ Error al buscar hoteles por tipo.');
            });
    }

    function buscarHotelesPorTipoYComunidad(tipoHotel, comunidad) {
        showLoader();
        fetch(`../../controllers/chatbotController.php?action=buscar_tipo_comunidad&tipo=${encodeURIComponent(tipoHotel)}&comunidad=${encodeURIComponent(comunidad)}`)
            .then(r => r.json())
            .then(data => {
                hideLoader();
                if (data.status === 'ok') {
                    createHotelesCarousel(data.data);
                } else {
                    addMessage('bot', '❌ No se encontraron hoteles con esos filtros.');
                }
            })
            .catch(() => {
                hideLoader();
                addMessage('bot', '❌ Error al buscar hoteles por tipo y comunidad.');
            });
    }

    function mostrarHabitacionesLibres(habitaciones) {
        if (habitaciones.length === 0) {
            addMessage('bot', 'No hay habitaciones libres disponibles.');
            return;
        }

        let html = '<div class="carousel-container habitaciones-container"><div class="carousel">';
        habitaciones.forEach(hab => {
            html += `
            <div class="carousel-card">
                <img src="${hab.imagenes}" alt="Habitación ${hab.numero_habitacion}" />
                <h5>Habitación ${hab.numero_habitacion}</h5>
                <p><b>Hotel:</b> ${hab.nombre_hotel}</p>
                <p><b>Precio:</b> Bs ${hab.precio_noche} / $${(hab.precio_noche / 7).toFixed(2)}</p>
                <p><b>Piso:</b> ${hab.piso}</p>
                <p><b>Capacidad:</b> ${hab.capacidad_personas} personas</p>
                <button class="btn-reservar" data-id="${hab.id_habitacion}">Reservar</button>
            </div>`;
        });
        html += '</div></div>';
        addMessage('bot', html, true);

        document.querySelectorAll('.btn-reservar').forEach(btn => {
            btn.onclick = () => startReserva(btn.dataset.id);
        });
    }

    window.loadHabitacionesLibres = loadHabitacionesLibres;
});