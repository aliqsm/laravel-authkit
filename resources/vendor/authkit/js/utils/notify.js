const notify = {

    // -------------------------------------
    // Global Config
    // -------------------------------------
    config: {
        desktop: {
            position: 'top-right',
            duration: 4000,
            animation: {
                direction: 'right',
                duration: 300,
            },
        },

        mobile: {
            position: 'top-center',
            duration: 4000,
            animation: {
                direction: 'top',
                duration: 250,
            },
        },
    },


    show(type, text, duration) {

        // -------------------------------------
        // Device Config
        // -------------------------------------
        const config = window.matchMedia('(max-width: 768px)').matches
            ? this.config.mobile
            : this.config.desktop;


        // -------------------------------------
        // Container
        // -------------------------------------
        let container = document.querySelector('#notifications-container');
        if (!container) {
            const positions = {
                'top-right': 'top-0 start-0',
                'top-center': 'top-0 start-50 translate-middle-x',
                'bottom-right': 'bottom-0 start-0',
                'bottom-center': 'bottom-0 start-50 translate-middle-x',
            };

            container = document.createElement('div');
            container.id = "notifications-container"
            container.className = `position-fixed ${positions[config.position]} p-2 d-flex flex-column align-items-center`;
            container.style.cssText = 'z-index:1090;width:max-content;max-width:calc(480px - 1rem);box-sizing:border-box;pointer-events:none;';
            document.body.appendChild(container);
        }


        // -------------------------------------
        // Animation
        // -------------------------------------
        const direction = {
            top: 'translateY(-12px)',
            bottom: 'translateY(12px)',
            left: 'translateX(-12px)',
            right: 'translateX(12px)',
        };

        const animationDirection = direction[config.animation.direction];
        const animationDuration = config.animation.duration;


        // -------------------------------------
        // Alert Icon
        // -------------------------------------
        const icons = {
            info: {
                color: 'text-body',
                icon: ` <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="transform:rotate(180deg)">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 16v-4"/>
                            <path d="M12 8h.01"/>
                        </svg>`
            },
            success: {
                color: 'text-success',
                icon: ` <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"></path><path d="M7.75 12L10.58 14.83L16.25 9.17004"></path>
                        </svg>`
            },
            danger: {
                color: 'text-danger',
                icon: ` <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"></path><path d="M9.16998 14.83L14.83 9.17004"></path>
                            <path d="M14.83 14.83L9.16998 9.17004"></path>
                        </svg>`
            },
            close: {
                color: 'text-body',
                icon: ` <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="6" y1="6" x2="18" y2="18"></line><line x1="18" y1="6" x2="6" y2="18"></line>
                        </svg>`
            }
        }


        // -------------------------------------
        // Alert HTML
        // -------------------------------------
        const alert = document.createElement('div');
        alert.className = 'bg-body-secondary text-body rounded-4 mb-1 shadow-sm border d-flex align-items-center';
        alert.style.cssText = `gap:14px; padding:14px; opacity:0; transform:${animationDirection};transition:opacity ${animationDuration}ms ease,transform ${animationDuration}ms ease;pointer-events:auto;box-sizing:border-box;width:340px;max-width:calc(100vw - 32px);min-width:0;`;

        alert.innerHTML = `
            <div class="${icons[type].color} flex-shrink-0">
                ${icons[type].icon}
            </div>
            <div class="flex-grow-1 text-start overflow-hidden fw-medium text-body text-break" style="font-size:13px; display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;line-clamp:2;">
                ${text}
            </div>
            <button type="button" class="btn p-0 border-0">
                ${icons.close.icon}
            </button>
        `;

        container.appendChild(alert);

        requestAnimationFrame(() => {
            alert.style.opacity = '1';
            alert.style.transform = 'translate(0, 0)';
        });


        // -------------------------------------
        // Remove Alert
        // -------------------------------------
        let removed = false;

        const removeAlert = () => {
            if (removed) return;
            removed = true;

            alert.style.opacity = '0';
            alert.style.transform = animationDirection;

            setTimeout(() => {
                alert.remove();

                if (!container.children.length) {
                    container.remove();
                }
            }, animationDuration);
        };

        alert.querySelector('button').addEventListener('click', removeAlert);


        // -------------------------------------
        // Auto Remove
        // -------------------------------------
        setTimeout(removeAlert, duration ?? config.duration);
    },



    // -------------------------------------
    // Notification Types
    // -------------------------------------
    info(text, duration) {
        return this.show('info', text, duration);
    },

    success(text, duration) {
        return this.show('success', text, duration);
    },

    error(text, duration) {
        return this.show('danger', text, duration);
    },

};

export default notify;