class ReservationNotifications {
    constructor() {
        this.notifications = [];
        this.lastCheck = null;
        this.checkInterval = null;
        this.soundEnabled = true;
        this.audioContext = null;
        this.userInteracted = false;
        this.autoCheckEnabled = true; // Habilitar verificación automática
        this.soundPlayedCount = 0; // Contador de veces que se ha reproducido el sonido
        this.maxSoundPlays = 1; // Máximo 1 vez por sesión
        this.init();
    }

    init() {
        console.log('Inicializando sistema de notificaciones...');
        this.createNotificationIcon();
        this.startPeriodicCheck();
        this.bindEvents();
        
        // Verificación inicial automática después de un breve delay
        setTimeout(() => {
            console.log('🔔 Iniciando verificación automática inicial...');
            this.checkNotifications();
        }, 2000); // 2 segundos después de cargar la página
        
        console.log('Sistema de notificaciones inicializado con verificación automática');
    }

    createNotificationIcon() {
        try {
            // Usar el icono de notificaciones existente en el template
            const existingNotification = document.querySelector('.navbar-dropdown.dropdown-notifications');
            if (!existingNotification) {
                console.warn('Elemento de notificaciones no encontrado en el template');
                return;
            }

            // Usar el badge existente del template
            const existingBadge = document.getElementById('wrapper_badge_noti');
            if (existingBadge) {
                // Renombrar el ID para nuestro uso
                existingBadge.id = 'notification-badge';
                existingBadge.style.display = 'none';
                existingBadge.textContent = '0';
                console.log('✅ Badge de notificación existente configurado exitosamente');
            } else {
                console.warn('⚠️ No se encontró el badge existente en el template');
            }
            
            // Modificar el dropdown existente para mostrar nuestras notificaciones
            const dropdown = existingNotification.querySelector('.dropdown-menu');
            if (dropdown) {
                dropdown.id = 'notification-dropdown';
                
                // Agregar nuestras notificaciones al final del dropdown existente
                const existingList = dropdown.querySelector('.dropdown-notifications-list');
                if (existingList) {
                    // Crear sección para notificaciones de reservas
                    const reservationSection = document.createElement('li');
                    reservationSection.className = 'dropdown-divider';
                    existingList.appendChild(reservationSection);
                    
                    const reservationHeader = document.createElement('li');
                    reservationHeader.className = 'dropdown-menu-header border-bottom';
                    reservationHeader.innerHTML = `
                        <div class="dropdown-header d-flex align-items-center py-3">
                            <h5 class="text-body mb-0 me-auto">Notificaciones de Reservas</h5>
                            <button class="btn btn-sm btn-outline-secondary" id="mark-all-read" style="font-size: 0.75rem;">
                                Marcar todas como leídas
                            </button>
                        </div>
                    `;
                    existingList.appendChild(reservationHeader);
                    
                    const reservationList = document.createElement('li');
                    reservationList.id = 'notification-list';
                    reservationList.className = 'dropdown-notifications-list scrollable-container';
                    reservationList.innerHTML = `
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                <div class="text-center text-muted py-3">
                                    <i data-feather="bell-off" class="mb-2"></i>
                                    <p class="mb-0">No hay notificaciones de reservas</p>
                                </div>
                            </li>
                        </ul>
                    `;
                    existingList.appendChild(reservationList);
                    
                    feather.replace();
                    console.log('✅ Dropdown de notificaciones configurado exitosamente');
                } else {
                    console.warn('⚠️ No se pudo encontrar la lista de notificaciones existente');
                }
            } else {
                console.warn('⚠️ No se pudo encontrar el dropdown menu para configurar las notificaciones');
            }
        } catch (error) {
            console.error('❌ Error al crear el icono de notificaciones:', error);
        }
    }

    startPeriodicCheck() {
        // Verificar notificaciones cada 10 segundos para mayor responsividad
        this.checkInterval = setInterval(() => {
            if (this.autoCheckEnabled) {
                console.log('🔔 Verificación periódica automática...');
                this.checkNotifications();
            }
        }, 10000); // Cada 10 segundos

        console.log('✅ Verificación periódica iniciada cada 10 segundos');
    }

    async checkNotifications() {
        console.log('🔔 Iniciando verificación de notificaciones...');
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('❌ CSRF token no encontrado');
                return;
            }

            console.log('🔔 Enviando petición al servidor...');
            const baseUrl = document.querySelector('meta[name="app-url"]').getAttribute('content');
            const response = await fetch(`${baseUrl}/notifications/reservations`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content')
                }
            });

            console.log('📡 Respuesta del servidor:', response.status);
            if (response.ok) {
                const data = await response.json();
                console.log('📡 Datos recibidos:', data);
                
                if (data.success) {
                    console.log('📬 Procesando notificaciones:', data.notifications.length);
                    if (data.debug) {
                        console.log('🔍 Debug info:', data.debug);
                    }
                    this.updateNotifications(data.notifications);
                } else {
                    console.error('❌ Error en la respuesta del servidor:', data.message);
                }
            } else {
                console.error('❌ Error en la respuesta:', response.status, response.statusText);
            }
        } catch (error) {
            console.error('❌ Error checking notifications:', error);
        }
    }

    updateNotifications(newNotifications) {
        const hasNewNotifications = this.hasNewNotifications(newNotifications);
        
        console.log('📬 Actualizando notificaciones...');
        console.log('📬 Notificaciones anteriores:', this.notifications.length);
        console.log('📬 Notificaciones nuevas:', newNotifications.length);
        console.log('📬 Hay notificaciones nuevas:', hasNewNotifications);
        
        this.notifications = newNotifications;
        this.updateNotificationUI();
        
        if (hasNewNotifications && this.soundEnabled) {
            console.log('🔊 Reproduciendo sonido por nuevas notificaciones...');
            this.playNotificationSound();
        } else if (hasNewNotifications && !this.soundEnabled) {
            console.log('🔇 Sonido deshabilitado, no se reproduce');
        }
    }

    hasNewNotifications(newNotifications) {
        if (!this.lastCheck) {
            this.lastCheck = new Date();
            // En la primera carga, reproducir sonido si hay notificaciones
            return newNotifications.length > 0;
        }

        const lastCheckTime = new Date(this.lastCheck);
        return newNotifications.some(notification => {
            const notificationTime = new Date(notification.timestamp);
            return notificationTime > lastCheckTime;
        });
    }

    countProductNotifications() {
        // Contar las notificaciones de productos existentes en el DOM
        const productSection = document.querySelector('.dropdown-notifications-list');
        if (!productSection) {
            console.log('🔍 No se encontró la sección de productos');
            return 0;
        }
        
        // Buscar específicamente el texto "1 PRODUCTOS" para obtener el número exacto
        const productText = productSection.textContent;
        console.log('🔍 Texto de productos encontrado:', productText);
        
        const productMatch = productText.match(/(\d+)\s+PRODUCTOS/i);
        
        if (productMatch) {
            const count = parseInt(productMatch[1]);
            console.log('🔍 Productos encontrados:', count);
            return count;
        }
        
        console.log('🔍 No se encontró patrón de productos');
        return 0;
    }

    updateNotificationUI() {
        const badge = document.getElementById('notification-badge');
        const notificationList = document.getElementById('notification-list');
        
        // Verificar que los elementos existan antes de manipularlos
        if (!badge || !notificationList) {
            console.warn('⚠️ Elementos de notificación no encontrados en el DOM');
            return;
        }
        
        // Contar todas las notificaciones (productos + reservas)
        const productNotifications = this.countProductNotifications();
        const totalNotifications = productNotifications + this.notifications.length;
        
        console.log('🔢 Conteo de notificaciones:', {
            productos: productNotifications,
            reservas: this.notifications.length,
            total: totalNotifications
        });
        
        if (totalNotifications > 0) {
            // Mostrar badge con contador total
            badge.textContent = totalNotifications;
            badge.style.display = 'block';
            badge.classList.remove('d-none');
            badge.classList.add('d-block');
            
            // Actualizar lista de notificaciones usando la estructura existente
            const listGroup = notificationList.querySelector('.list-group');
            if (listGroup) {
                listGroup.innerHTML = this.notifications.map(notification => `
                    <li class="list-group-item list-group-item-action dropdown-notifications-item">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <div class="avatar">
                                    <span class="avatar-initial rounded-circle bg-label-warning">
                                        <i class="ti ti-${notification.type === 'reservation_tomorrow' ? 'calendar' : 'clock'}"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">${notification.title}</h6>
                                <p class="mb-1 text-muted small">${notification.message}</p>
                                <small class="text-muted">${this.formatTime(notification.timestamp)}</small>
                            </div>
                            <div class="flex-shrink-0">
                                <button class="btn btn-sm btn-outline-secondary mark-read-btn" data-notification-id="${notification.id}" style="font-size: 0.7rem;">
                                    <i class="ti ti-x"></i>
                                </button>
                            </div>
                        </div>
                    </li>
                `).join('');
            }
            
            console.log(`✅ ${this.notifications.length} notificaciones de reservas + ${productNotifications} notificaciones de productos = ${totalNotifications} total`);
        } else {
            // Ocultar badge
            badge.style.display = 'none';
            badge.classList.add('d-none');
            badge.classList.remove('d-block');
            
            // Mostrar mensaje de no notificaciones
            const listGroup = notificationList.querySelector('.list-group');
            if (listGroup) {
                listGroup.innerHTML = `
                    <li class="list-group-item list-group-item-action dropdown-notifications-item">
                        <div class="text-center text-muted py-3">
                            <i class="ti ti-bell-off mb-2"></i>
                            <p class="mb-0">No hay notificaciones de reservas</p>
                        </div>
                    </li>
                `;
            }
            
            console.log('📭 No hay notificaciones para mostrar');
        }
        
        this.lastCheck = new Date();
    }

    playNotificationSound() {
        console.log('🔊 Intentando reproducir sonido de notificación...');
        console.log('🔊 Sonido habilitado:', this.soundEnabled);
        console.log('🔊 Usuario ha interactuado:', this.userInteracted);
        console.log('🔊 Veces reproducido:', this.soundPlayedCount, '/', this.maxSoundPlays);
        
        if (!this.soundEnabled) {
            console.log('🔇 Sonido deshabilitado por el usuario');
            return;
        }

        // Verificar si ya se ha reproducido el máximo de veces
        if (this.soundPlayedCount >= this.maxSoundPlays) {
            console.log('🔇 Ya se reprodujo el sonido una vez, no se reproduce más');
            return;
        }

        // Inicializar AudioContext automáticamente para reproducción automática
        if (!this.userInteracted) {
            console.log('🔊 Inicializando AudioContext automáticamente...');
            this.initializeAudioContext();
            this.userInteracted = true;
        }

        try {
            // Intentar reproducir el sonido personalizado primero
            const baseUrl = document.querySelector('meta[name="app-url"]').getAttribute('content');
            const audioPath = `${baseUrl}/assets/sonido/reserva.mp3`;
            console.log('🔊 Intentando cargar archivo:', audioPath);
            
            const audio = new Audio(audioPath);
            audio.volume = 0.8; // Volumen más alto
            audio.preload = 'auto';
            
            // Agregar event listeners para debugging
            audio.addEventListener('loadstart', () => console.log('🔊 Iniciando carga del audio'));
            audio.addEventListener('loadeddata', () => console.log('🔊 Datos del audio cargados'));
            audio.addEventListener('canplay', () => console.log('🔊 Audio puede reproducirse'));
            audio.addEventListener('canplaythrough', () => console.log('🔊 Audio listo para reproducir completamente'));
            audio.addEventListener('error', (e) => {
                console.error('🔊 Error en el audio:', e);
                console.error('🔊 Error details:', audio.error);
            });
            audio.addEventListener('ended', () => console.log('🔊 Audio terminado'));
            audio.addEventListener('pause', () => console.log('🔊 Audio pausado'));
            audio.addEventListener('play', () => console.log('🔊 Audio iniciado'));
            
            // Intentar reproducir
            const playPromise = audio.play();
            
            if (playPromise !== undefined) {
                playPromise.then(() => {
                    console.log('✅ Sonido personalizado reproducido exitosamente');
                    this.soundPlayedCount++; // Incrementar contador
                    console.log('🔊 Contador de reproducciones:', this.soundPlayedCount);
                }).catch(error => {
                    console.log('❌ No se pudo reproducir el sonido personalizado:', error);
                    console.log('🔄 Intentando sonido del sistema...');
                    // Fallback: usar sonido del sistema
                    this.playSystemSound();
                });
            } else {
                console.log('⚠️ play() no retornó una promesa');
            }
        } catch (error) {
            console.error('❌ Error creando objeto Audio:', error);
            this.playSystemSound();
        }
    }

    playSystemSound() {
        try {
            console.log('🔊 Reproduciendo sonido del sistema...');
            
            // Crear o reutilizar AudioContext
            if (!this.audioContext) {
                this.audioContext = new (window.AudioContext || window.webkitAudioContext)();
                console.log('🔊 AudioContext creado:', this.audioContext.state);
            }
            
            // Verificar si el AudioContext está suspendido (requiere interacción del usuario)
            if (this.audioContext.state === 'suspended') {
                console.log('🔊 AudioContext suspendido, intentando reanudar...');
                this.audioContext.resume().then(() => {
                    console.log('✅ AudioContext reanudado');
                    this.playSystemSoundTone();
                }).catch(error => {
                    console.error('❌ No se pudo reanudar AudioContext:', error);
                    // Fallback: intentar con un beep simple usando HTML5 Audio
                    this.playSimpleBeep();
                });
            } else {
                this.playSystemSoundTone();
            }
        } catch (error) {
            console.error('❌ Error en playSystemSound:', error);
            // Fallback: intentar con un beep simple usando HTML5 Audio
            this.playSimpleBeep();
        }
    }

    playSystemSoundTone() {
        try {
            const oscillator = this.audioContext.createOscillator();
            const gainNode = this.audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(this.audioContext.destination);
            
            // Crear una melodía simple de notificación
            oscillator.frequency.setValueAtTime(800, this.audioContext.currentTime);
            oscillator.frequency.setValueAtTime(600, this.audioContext.currentTime + 0.1);
            oscillator.frequency.setValueAtTime(800, this.audioContext.currentTime + 0.2);
            
            gainNode.gain.setValueAtTime(0.3, this.audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, this.audioContext.currentTime + 0.3);
            
            oscillator.start(this.audioContext.currentTime);
            oscillator.stop(this.audioContext.currentTime + 0.3);
            console.log('✅ Sonido del sistema reproducido exitosamente');
            this.soundPlayedCount++; // Incrementar contador
            console.log('🔊 Contador de reproducciones:', this.soundPlayedCount);
        } catch (error) {
            console.error('❌ Error creando tono del sistema:', error);
            // Último recurso: beep simple
            this.playSimpleBeep();
        }
    }

    playSimpleBeep() {
        try {
            console.log('🔊 Intentando beep simple...');
            // Crear un beep muy simple usando data URI
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.value = 1000; // Frecuencia más alta y audible
            gainNode.gain.value = 0.1; // Volumen bajo
            
            oscillator.start();
            oscillator.stop(audioContext.currentTime + 0.1); // Beep corto
            
            console.log('✅ Beep simple reproducido');
            this.soundPlayedCount++; // Incrementar contador
            console.log('🔊 Contador de reproducciones:', this.soundPlayedCount);
        } catch (error) {
            console.error('❌ No se pudo reproducir ningún sonido:', error);
            console.log('🔇 El navegador no permite reproducir sonidos');
        }
    }

    formatTime(timestamp) {
        const now = new Date();
        const time = new Date(timestamp);
        const diffMs = now - time;
        const diffMins = Math.floor(diffMs / 60000);
        
        if (diffMins < 1) return 'Hace un momento';
        if (diffMins < 60) return `Hace ${diffMins} min`;
        
        const diffHours = Math.floor(diffMins / 60);
        if (diffHours < 24) return `Hace ${diffHours}h`;
        
        return time.toLocaleDateString('es-ES');
    }

    bindEvents() {
        // Marcar notificación como leída
        document.addEventListener('click', (e) => {
            if (e.target.closest('.mark-read-btn')) {
                const btn = e.target.closest('.mark-read-btn');
                const notificationId = btn.getAttribute('data-notification-id');
                this.markAsRead(notificationId);
            }
        });

        // Marcar todas como leídas
        document.addEventListener('click', (e) => {
            if (e.target.closest('#mark-all-read')) {
                this.markAllAsRead();
            }
        });

        // Inicializar AudioContext en la primera interacción del usuario
        document.addEventListener('click', (e) => {
            if (!this.userInteracted) {
                this.userInteracted = true;
                console.log('🔊 Usuario ha interactuado, inicializando AudioContext...');
                this.initializeAudioContext();
            }
        });

        // También inicializar en otros eventos de interacción
        document.addEventListener('keydown', (e) => {
            if (!this.userInteracted) {
                this.userInteracted = true;
                console.log('🔊 Usuario ha interactuado (teclado), inicializando AudioContext...');
                this.initializeAudioContext();
            }
        });
    }

    initializeAudioContext() {
        try {
            if (!this.audioContext) {
                this.audioContext = new (window.AudioContext || window.webkitAudioContext)();
                console.log('🔊 AudioContext inicializado:', this.audioContext.state);
            }
        } catch (error) {
            console.error('❌ Error inicializando AudioContext:', error);
        }
    }

    async markAsRead(notificationId) {
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('CSRF token no encontrado');
                return;
            }

            const baseUrl = document.querySelector('meta[name="app-url"]').getAttribute('content');
            const response = await fetch(`${baseUrl}/notifications/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content')
                },
                body: JSON.stringify({
                    notification_id: notificationId
                })
            });

            if (response.ok) {
                // Remover la notificación de la lista
                this.notifications = this.notifications.filter(n => n.id !== notificationId);
                this.updateNotificationUI();
            } else {
                console.error('Error en la respuesta del servidor:', response.status, response.statusText);
            }
        } catch (error) {
            console.error('Error marking notification as read:', error);
        }
    }

    async markAllAsRead() {
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('CSRF token no encontrado');
                return;
            }

            const baseUrl = document.querySelector('meta[name="app-url"]').getAttribute('content');
            const response = await fetch(`${baseUrl}/notifications/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content')
                },
                body: JSON.stringify({
                    mark_all: true
                })
            });

            if (response.ok) {
                this.notifications = [];
                this.updateNotificationUI();
            } else {
                console.error('Error en la respuesta del servidor:', response.status, response.statusText);
            }
        } catch (error) {
            console.error('Error marking all notifications as read:', error);
        }
    }

    // Método para probar el sonido manualmente (útil para debugging)
    testSound() {
        console.log('🧪 Probando sonido manualmente...');
        console.log('🧪 Estado actual:', {
            soundEnabled: this.soundEnabled,
            userInteracted: this.userInteracted,
            audioContext: this.audioContext ? this.audioContext.state : 'no creado'
        });
        
        // Forzar interacción del usuario si no ha ocurrido
        if (!this.userInteracted) {
            console.log('🧪 Forzando interacción del usuario...');
            this.userInteracted = true;
            this.initializeAudioContext();
        }
        
        this.playNotificationSound();
    }

    // Método para habilitar/deshabilitar sonido
    toggleSound() {
        this.soundEnabled = !this.soundEnabled;
        console.log('🔊 Sonido', this.soundEnabled ? 'habilitado' : 'deshabilitado');
        return this.soundEnabled;
    }

    // Método para habilitar/deshabilitar verificación automática
    toggleAutoCheck() {
        this.autoCheckEnabled = !this.autoCheckEnabled;
        console.log('🔔 Verificación automática', this.autoCheckEnabled ? 'habilitada' : 'deshabilitada');
        return this.autoCheckEnabled;
    }

    // Método para resetear el contador de sonidos (útil para testing)
    resetSoundCounter() {
        this.soundPlayedCount = 0;
        console.log('🔄 Contador de sonidos reseteado a 0');
    }

    // Método de debugging completo
    async debugNotifications() {
        console.log('🔍 Iniciando debug completo del sistema de notificaciones...');
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('❌ CSRF token no encontrado');
                return;
            }

            console.log('🔍 Enviando petición al servidor...');
            const baseUrl = document.querySelector('meta[name="app-url"]').getAttribute('content');
            const response = await fetch(`${baseUrl}/notifications/debug`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content')
                }
            });

            console.log('🔍 Respuesta recibida:', response.status);
            
            if (response.ok) {
                const data = await response.json();
                console.log('🔍 Debug completo recibido:', data);
                
                if (data.success && data.debug) {
                    console.log('📊 === RESUMEN DEL DEBUG ===');
                    console.log('📅 Fecha actual del servidor:', data.debug.current_time);
                    console.log('📅 Hoy (servidor):', data.debug.today);
                    console.log('📅 Mañana (servidor):', data.debug.tomorrow);
                    console.log('📋 Total reservas en BD (sin filtros):', data.debug.all_reservations_raw_count);
                    console.log('📋 Total reservas activas (con filtros):', data.debug.all_reservations_filtered_count);
                    console.log('📋 Reservas de mañana (filtro):', data.debug.tomorrow_count_filter);
                    console.log('📋 Reservas de mañana (query whereDate):', data.debug.tomorrow_count_query);
                    console.log('📋 Reservas de mañana (query string):', data.debug.tomorrow_count_string);
                    console.log('📋 Reservas de hoy:', data.debug.today_count);
                    
                    if (data.debug.all_reservations_raw && data.debug.all_reservations_raw.length > 0) {
                        console.log('📋 === TODAS LAS RESERVAS EN LA BASE DE DATOS ===');
                        data.debug.all_reservations_raw.forEach((reserva, index) => {
                            console.log(`${index + 1}. ID: ${reserva.id}, Fecha Original: ${reserva.fecha_reserva}, Fecha Formateada: ${reserva.fecha_reserva_formatted}, Estado: ${reserva.estado}, Cliente: ${reserva.cliente}, Habitación: ${reserva.habitacion}`);
                        });
                    } else {
                        console.log('📋 No hay reservas en la base de datos');
                    }
                    
                    if (data.debug.all_reservations_filtered && data.debug.all_reservations_filtered.length > 0) {
                        console.log('📋 === RESERVAS ACTIVAS (POR CONFIRMAR/CONFIRMADO) ===');
                        data.debug.all_reservations_filtered.forEach((reserva, index) => {
                            console.log(`${index + 1}. ID: ${reserva.id}, Fecha Original: ${reserva.fecha_reserva}, Fecha Formateada: ${reserva.fecha_reserva_formatted}, Estado: ${reserva.estado}, Cliente: ${reserva.cliente}, Habitación: ${reserva.habitacion}`);
                        });
                    } else {
                        console.log('📋 No hay reservas activas (Por Confirmar/Confirmado)');
                    }
                    
                    if (data.debug.tomorrow_reservations_query && data.debug.tomorrow_reservations_query.length > 0) {
                        console.log('📋 === RESERVAS DE MAÑANA (query whereDate) ===');
                        data.debug.tomorrow_reservations_query.forEach((reserva, index) => {
                            console.log(`${index + 1}. ID: ${reserva.id}, Fecha: ${reserva.fecha_reserva}, Estado: ${reserva.estado}, Cliente: ${reserva.cliente}, Habitación: ${reserva.habitacion}`);
                        });
                    } else {
                        console.log('📋 No hay reservas para mañana (query whereDate)');
                    }
                    
                    if (data.debug.tomorrow_reservations_string && data.debug.tomorrow_reservations_string.length > 0) {
                        console.log('📋 === RESERVAS DE MAÑANA (query string) ===');
                        data.debug.tomorrow_reservations_string.forEach((reserva, index) => {
                            console.log(`${index + 1}. ID: ${reserva.id}, Fecha: ${reserva.fecha_reserva}, Estado: ${reserva.estado}, Cliente: ${reserva.cliente}, Habitación: ${reserva.habitacion}`);
                        });
                    } else {
                        console.log('📋 No hay reservas para mañana (query string)');
                    }
                    
                    if (data.debug.tomorrow_reservations_filter && data.debug.tomorrow_reservations_filter.length > 0) {
                        console.log('📋 === RESERVAS DE MAÑANA (filtro manual) ===');
                        data.debug.tomorrow_reservations_filter.forEach((reserva, index) => {
                            console.log(`${index + 1}. ID: ${reserva.id}, Fecha: ${reserva.fecha_reserva}, Estado: ${reserva.estado}, Cliente: ${reserva.cliente}, Habitación: ${reserva.habitacion}`);
                        });
                    } else {
                        console.log('📋 No hay reservas para mañana (filtro manual)');
                    }
                    
                    if (data.debug.today_reservations && data.debug.today_reservations.length > 0) {
                        console.log('📋 === RESERVAS DE HOY (deberían generar notificaciones) ===');
                        data.debug.today_reservations.forEach((reserva, index) => {
                            console.log(`${index + 1}. ID: ${reserva.id}, Fecha: ${reserva.fecha_reserva}, Estado: ${reserva.estado}, Cliente: ${reserva.cliente}, Habitación: ${reserva.habitacion}`);
                        });
                    } else {
                        console.log('📋 No hay reservas para hoy');
                    }
                    
                    console.log('📊 === FIN DEL DEBUG ===');
                } else {
                    console.error('❌ Error en la respuesta del servidor:', data);
                }
            } else {
                console.error('❌ Error en la respuesta del debug:', response.status, response.statusText);
                const errorText = await response.text();
                console.error('❌ Detalles del error:', errorText);
            }
        } catch (error) {
            console.error('❌ Error en debug:', error);
        }
    }

    // Método para probar la API de notificaciones directamente
    async testNotificationsAPI() {
        console.log('🧪 Probando API de notificaciones directamente...');
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('❌ CSRF token no encontrado');
                return;
            }

            console.log('🧪 Enviando petición a /hotelconsunatV3/public/notifications/reservations...');
            const response = await fetch('/hotelconsunatV3/public/notifications/reservations', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content')
                }
            });

            console.log('🧪 Respuesta recibida:', response.status);
            
            if (response.ok) {
                const data = await response.json();
                console.log('🧪 Datos de la API:', data);
                
                if (data.success) {
                    console.log('✅ API funcionando correctamente');
                    console.log('📊 Notificaciones encontradas:', data.count);
                    console.log('📋 Notificaciones:', data.notifications);
                    
                    if (data.debug) {
                        console.log('🔍 Debug info:', data.debug);
                    }
                } else {
                    console.error('❌ API retornó error:', data.message);
                }
            } else {
                console.error('❌ Error en la respuesta:', response.status, response.statusText);
                const errorText = await response.text();
                console.error('❌ Detalles del error:', errorText);
            }
        } catch (error) {
            console.error('❌ Error en test API:', error);
        }
    }

    // Método para probar la visualización de notificaciones
    testNotificationDisplay() {
        console.log('🧪 Probando visualización de notificaciones...');
        
        // Crear notificaciones de prueba
        const testNotifications = [
            {
                id: 'test_tomorrow_1',
                type: 'reservation_tomorrow',
                title: 'Reserva próxima a vencer',
                message: 'La reserva de CLIENTES VARIOS en CUARTO 206 vence mañana (26/09/2025)',
                reservation_id: 1,
                room: 'CUARTO 206',
                client: 'CLIENTES VARIOS',
                fecha_reserva: '2025-09-26',
                sound: true,
                timestamp: new Date().toISOString()
            }
        ];
        
        console.log('🧪 Notificaciones de prueba creadas:', testNotifications);
        
        // Actualizar la UI con las notificaciones de prueba
        this.updateNotifications(testNotifications);
        
        console.log('🧪 Visualización de notificaciones probada');
    }

    destroy() {
        if (this.checkInterval) {
            clearInterval(this.checkInterval);
        }
        if (this.audioContext && this.audioContext.state !== 'closed') {
            this.audioContext.close();
        }
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM cargado, inicializando notificaciones...');
    try {
        window.reservationNotifications = new ReservationNotifications();
        console.log('Sistema de notificaciones creado exitosamente');
        
        // Exponer métodos de debugging globalmente
        window.testNotificationSound = () => window.reservationNotifications.testSound();
        window.toggleNotificationSound = () => window.reservationNotifications.toggleSound();
        window.toggleAutoCheck = () => window.reservationNotifications.toggleAutoCheck();
        window.resetSoundCounter = () => window.reservationNotifications.resetSoundCounter();
        window.checkNotificationsNow = () => window.reservationNotifications.checkNotifications();
        window.debugNotifications = () => window.reservationNotifications.debugNotifications();
        window.testNotificationsAPI = () => window.reservationNotifications.testNotificationsAPI();
        window.testNotificationDisplay = () => window.reservationNotifications.testNotificationDisplay();
        
        console.log('🔧 Métodos de debugging disponibles:');
        console.log('🔧 testNotificationSound() - Probar sonido manualmente');
        console.log('🔧 toggleNotificationSound() - Habilitar/deshabilitar sonido');
        console.log('🔧 toggleAutoCheck() - Habilitar/deshabilitar verificación automática');
        console.log('🔧 resetSoundCounter() - Resetear contador de sonidos');
        console.log('🔧 checkNotificationsNow() - Verificar notificaciones inmediatamente');
        console.log('🔧 debugNotifications() - Debug completo del sistema');
        console.log('🔧 testNotificationsAPI() - Probar API de notificaciones directamente');
        console.log('🔧 testNotificationDisplay() - Probar visualización de notificaciones');
        
    } catch (error) {
        console.error('Error al inicializar notificaciones:', error);
    }
});
