import './bootstrap';
import './bones/registry';
import './boneyard-loading';
import 'bootstrap';

const desktopNav = window.matchMedia('(min-width: 992px)');
const navDropdowns = document.querySelectorAll('.navbar .nav-item.dropdown');

const closeDropdown = (dropdown) => {
    const toggle = dropdown.querySelector('.dropdown-toggle');
    const menu = dropdown.querySelector('.dropdown-menu');

    toggle?.classList.remove('show');
    toggle?.setAttribute('aria-expanded', 'false');
    menu?.classList.remove('show');
};

const closeAllDropdowns = () => {
    navDropdowns.forEach(closeDropdown);
};

navDropdowns.forEach((dropdown) => {
    const toggle = dropdown.querySelector('.dropdown-toggle');
    const menu = dropdown.querySelector('.dropdown-menu');

    dropdown.addEventListener('mouseenter', () => {
        if (!desktopNav.matches) {
            return;
        }

        closeAllDropdowns();
        toggle?.classList.add('show');
        toggle?.setAttribute('aria-expanded', 'true');
        menu?.classList.add('show');
    });

    dropdown.addEventListener('mouseleave', () => {
        if (desktopNav.matches) {
            closeDropdown(dropdown);
        }
    });

    toggle?.addEventListener('click', (event) => {
        if (!desktopNav.matches) {
            return;
        }

        event.preventDefault();
        event.stopPropagation();
        closeAllDropdowns();

        if (toggle.href) {
            window.location.assign(toggle.href);
        }
    });
});

desktopNav.addEventListener('change', closeAllDropdowns);

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeAllDropdowns();
    }
});

document.querySelectorAll('form[data-submit-lock]').forEach((form) => {
    form.addEventListener('submit', () => {
        const button = form.querySelector('button[type="submit"]');

        if (!button || button.disabled) {
            return;
        }

        button.dataset.originalLabel = button.textContent;
        button.textContent = button.dataset.submitLabel || 'Procesando...';
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
    });
});

window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[data-submit-lock] button[data-original-label]').forEach((button) => {
        button.textContent = button.dataset.originalLabel;
        button.disabled = false;
        button.removeAttribute('aria-busy');
    });
});

const chatbotRoot = document.querySelector('.citizen-chatbot');

if (chatbotRoot) {
    const launcher = chatbotRoot.querySelector('.citizen-chatbot__launcher');
    const panel = chatbotRoot.querySelector('.citizen-chatbot__panel');
    const closeButton = chatbotRoot.querySelector('.citizen-chatbot__close');
    const messagesShell = chatbotRoot.querySelector('.citizen-chatbot__messages-shell');
    const messages = chatbotRoot.querySelector('.citizen-chatbot__messages');
    const form = chatbotRoot.querySelector('.citizen-chatbot__form');
    const input = chatbotRoot.querySelector('.citizen-chatbot__input');
    const endpoint = chatbotRoot.dataset.chatbotUrl;
    const sessionKey = 'calca_chatbot_session';
    const storage = {
        get(key) {
            try {
                return localStorage.getItem(key);
            } catch {
                return null;
            }
        },
        set(key, value) {
            try {
                localStorage.setItem(key, value);
            } catch {
                // The assistant still works when browser storage is unavailable.
            }
        },
    };
    let conversationId = Number(storage.get('calca_chatbot_conversation') || 0) || null;

    const sessionId = (() => {
        const existing = storage.get(sessionKey);

        if (existing) {
            return existing;
        }

        const created = `web-${crypto.randomUUID?.() ?? `${Date.now()}-${Math.random().toString(16).slice(2)}`}`;
        storage.set(sessionKey, created);

        return created;
    })();

    const scrollMessages = () => {
        messages.scrollTop = messages.scrollHeight;
    };

    const textBlock = (text) => {
        const wrapper = document.createElement('div');
        String(text || '').split('\n').forEach((line, index) => {
            if (index > 0) {
                wrapper.appendChild(document.createElement('br'));
            }

            wrapper.appendChild(document.createTextNode(line));
        });

        return wrapper;
    };

    const addMessage = (role, text, response = null) => {
        const item = document.createElement('article');
        item.className = `citizen-chatbot__message citizen-chatbot__message--${role}`;
        item.appendChild(textBlock(text));

        if (response?.action_buttons?.length) {
            const actions = document.createElement('div');
            actions.className = 'citizen-chatbot__actions';

            response.action_buttons.forEach((button) => {
                const actionButton = document.createElement('button');
                actionButton.type = 'button';
                actionButton.textContent = button.label;
                actionButton.dataset.action = button.action || '';

                if (button.office_id) {
                    actionButton.dataset.officeId = button.office_id;
                }

                if (button.service_id) {
                    actionButton.dataset.serviceId = button.service_id;
                }

                actionButton.addEventListener('click', () => {
                    sendMessage('', {
                        action: button.action,
                        office_id: button.office_id,
                        service_id: button.service_id,
                    });
                });

                actions.appendChild(actionButton);
            });

            item.appendChild(actions);
        }

        messages.appendChild(item);
        scrollMessages();
    };

    const setLoading = (loading) => {
        form.querySelector('button').disabled = loading;
        input.disabled = loading;
        chatbotRoot.querySelectorAll('.citizen-chatbot__actions button').forEach((button) => {
            button.disabled = loading;
        });
        chatbotRoot.classList.toggle('citizen-chatbot--loading', loading);
        messagesShell?.setAttribute('aria-busy', loading ? 'true' : 'false');
        window.CalcaBoneyard?.setLoading('chatbot-messages', loading, chatbotRoot);
    };

    const sendMessage = async (message, extra = {}) => {
        if (!endpoint) {
            return;
        }

        const cleanMessage = String(message || '').trim();

        if (cleanMessage) {
            addMessage('user', cleanMessage);
        }

        setLoading(true);

        try {
            const { data } = await window.axios.post(endpoint, {
                message: cleanMessage,
                session_id: sessionId,
                conversation_id: conversationId,
                ...extra,
            });

            if (data.conversation_id) {
                conversationId = data.conversation_id;
                storage.set('calca_chatbot_conversation', String(conversationId));
            }

            addMessage('bot', data.message, data);
        } catch (error) {
            const message = navigator.onLine
                ? 'No pude procesar la consulta. Intenta nuevamente o comunícate con Mesa de Partes.'
                : 'Parece que no tienes conexión. Revisa tu acceso a internet e intenta nuevamente.';
            addMessage('bot', message);
        } finally {
            setLoading(false);
            input.focus();
        }
    };

    const openChatbot = () => {
        panel.hidden = false;
        launcher.setAttribute('aria-expanded', 'true');
        chatbotRoot.classList.add('citizen-chatbot--open');

        if (!messages.dataset.started) {
            messages.dataset.started = 'true';
            addMessage('bot', 'Hola, soy el asistente municipal de Calca. Puedo orientarte por oficina, trámite, requisitos, costo, plazo o canal de atención.', {
                action_buttons: [
                    { label: 'Ver oficinas', action: 'back_to_offices' },
                    { label: 'Hablar con Mesa de Partes', action: 'start_attention' },
                ],
            });
        }

        input.focus();
    };

    const closeChatbot = () => {
        panel.hidden = true;
        launcher.setAttribute('aria-expanded', 'false');
        chatbotRoot.classList.remove('citizen-chatbot--open');
    };

    launcher.addEventListener('click', () => {
        if (panel.hidden) {
            openChatbot();
        } else {
            closeChatbot();
        }
    });

    closeButton.addEventListener('click', closeChatbot);

    panel.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeChatbot();
            launcher.focus();
        }
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const message = input.value;
        input.value = '';
        sendMessage(message);
    });
}
