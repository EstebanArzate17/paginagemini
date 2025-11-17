document.addEventListener('DOMContentLoaded', () => {

    // --- LÓGICA DEL CARRITO (GLOBAL) ---
    let cart = JSON.parse(localStorage.getItem('elixirCart')) || [];
    const cartCountElement = document.getElementById('cart-count');

    // Función para actualizar el contador del carrito en el header
    function updateCartCount() {
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        if (cartCountElement) {
            cartCountElement.textContent = totalItems;
        }
    }

    // Función para guardar el carrito en localStorage
    function saveCart() {
        localStorage.setItem('elixirCart', JSON.stringify(cart));
        updateCartCount();
    }

    // Manejador de clics global (delegación de eventos)
    document.addEventListener('click', (e) => {
        // 1. Agregar al carrito (desde catálogo o destacados)
        if (e.target.classList.contains('add-to-cart-btn')) {
            e.preventDefault();
            const btn = e.target;
            const id = btn.dataset.id;
            const name = btn.dataset.name;
            const price = parseFloat(btn.dataset.price);

            // Verificar si el producto ya está en el carrito
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }
            
            saveCart();
            
            // Feedback visual
            btn.textContent = '¡Agregado!';
            btn.style.background = '#28a745'; // Color verde éxito
            setTimeout(() => {
                btn.textContent = 'Agregar al carrito';
                btn.style.background = ''; // Vuelve al gradiente original (definido en CSS)
            }, 1500);
        }

        // 2. Navegación móvil
        if (e.target.closest('#mobile-nav-toggle')) {
            document.querySelector('.main-nav').classList.toggle('active');
        }
    });

    // Actualizar contador al cargar la página
    updateCartCount();

    // --- PÁGINA: index.html (Carrusel) ---
    const carousel = document.getElementById('main-carousel');
    if (carousel) {
        const slides = carousel.querySelectorAll('.carousel-slide');
        const prevBtn = document.getElementById('carousel-prev');
        const nextBtn = document.getElementById('carousel-next');
        let currentSlide = 0;
        const totalSlides = slides.length;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove('active');
                if (i === index) {
                    slide.classList.add('active');
                }
            });
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            showSlide(currentSlide);
        }

        nextBtn.addEventListener('click', nextSlide);
        prevBtn.addEventListener('click', prevSlide);

        // Auto-slide
        setInterval(nextSlide, 7000); // Cambia cada 7 segundos
        showSlide(currentSlide); // Muestra la primera slide al cargar
    }

    // --- PÁGINA: quienes_somos.html (Acordeón) ---
    const accordionHeaders = document.querySelectorAll('.accordion-header');
    if (accordionHeaders.length > 0) {
        accordionHeaders.forEach(header => {
            header.addEventListener('click', () => {
                const content = header.nextElementSibling;
                
                // Cerrar otros acordeones si se desea
                /*
                accordionHeaders.forEach(otherHeader => {
                    if (otherHeader !== header && otherHeader.classList.contains('active')) {
                        otherHeader.classList.remove('active');
                        otherHeader.nextElementSibling.style.maxHeight = null;
                    }
                });
                */

                // Abrir/Cerrar el actual
                header.classList.toggle('active');
                if (content.style.maxHeight) {
                    content.style.maxHeight = null; // Cerrar
                } else {
                    content.style.maxHeight = content.scrollHeight + 'px'; // Abrir
                }
            });
        });
    }

    // --- PÁGINA: login.html (Pestañas de Formulario) ---
    const tabContainer = document.querySelector('.login-container');
    if (tabContainer) {
        const tabButtons = tabContainer.querySelectorAll('.tab-btn');
        const forms = tabContainer.querySelectorAll('.login-form');

        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const formId = button.dataset.form;

                // Actualizar botones
                tabButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');

                // Mostrar formulario
                forms.forEach(form => {
                    if (form.id === formId) {
                        form.classList.add('active');
                    } else {
                        form.classList.remove('active');
                    }
                });
            });
        });
    }

    // --- PÁGINA: carrito.html (Formulario de Pago) ---
    const checkoutBtn = document.getElementById('checkout-btn');
    const paymentFormContainer = document.getElementById('payment-form-container');
    const paymentForm = document.getElementById('payment-form');
    
    if (checkoutBtn && paymentFormContainer && paymentForm) {
        
        // 1. Mostrar formulario de pago
        checkoutBtn.addEventListener('click', () => {
            paymentFormContainer.classList.add('active');
            checkoutBtn.style.display = 'none'; // Ocultar botón de proceder
            // Scroll suave hacia el formulario
            paymentForm.scrollIntoView({ behavior: 'smooth' });
        });

        // 2. Validación de Formulario de Pago
        paymentForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const requiredFields = paymentForm.querySelectorAll('[required]');
            let isValid = true;
            let firstInvalidField = null;

            // Limpiar errores previos
            requiredFields.forEach(field => {
                field.style.borderColor = '#333';
            });
            const errorMsg = document.getElementById('form-error-message');
            errorMsg.style.display = 'none';

            // Validar campos
            for (const field of requiredFields) {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#ff6b6b'; // Rojo error
                    if (!firstInvalidField) {
                        firstInvalidField = field;
                    }
                }
            }

            if (!isValid) {
                errorMsg.textContent = 'Por favor, completa todos los campos requeridos.';
                errorMsg.style.display = 'block';
                if (firstInvalidField) {
                    firstInvalidField.focus();
                }
            } else {
                // Simulación de pago exitoso
                alert('¡Pago exitoso!\nGracias por tu compra en Elixir.');
                
                // Limpiar carrito
                cart = [];
                saveCart();
                
                // Redirigir al inicio
                window.location.href = 'index.html';
            }
        });
    }

    // (Aquí iría la lógica para poblar dinámicamente el carrito.html
    // basado en el localStorage, pero el requisito pedía estático)

});