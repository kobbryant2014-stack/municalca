<section class="citizen-chatbot" data-chatbot-url="{{ route('citizen.chatbot.message') }}" aria-label="Asistente municipal">
    <button class="citizen-chatbot__launcher" type="button" aria-expanded="false" aria-controls="citizenChatbotPanel">
        <span aria-hidden="true">?</span>
        <strong>Atención ciudadana</strong>
    </button>

    <div class="citizen-chatbot__panel" id="citizenChatbotPanel" role="dialog" aria-modal="false" aria-labelledby="citizenChatbotTitle" hidden>
        <header class="citizen-chatbot__header">
            <div>
                <span>Asistente municipal</span>
                <strong id="citizenChatbotTitle">Orientación TUPA</strong>
            </div>
            <button class="citizen-chatbot__close" type="button" aria-label="Cerrar asistente">×</button>
        </header>

        <div class="citizen-chatbot__messages-shell" aria-busy="false">
            <div class="citizen-chatbot__messages" role="log" aria-live="polite" aria-relevant="additions"></div>
            <div class="citizen-chatbot__loader" data-boneyard-loader="chatbot-messages" hidden aria-hidden="true"></div>
        </div>

        <form class="citizen-chatbot__form">
            <label class="visually-hidden" for="citizenChatbotInput">Escribe tu consulta</label>
            <input id="citizenChatbotInput" class="citizen-chatbot__input" type="text" name="message" maxlength="1000" autocomplete="off" placeholder="Ej. quiero casarme, predial, defensa civil">
            <button class="citizen-chatbot__send" type="submit">Enviar</button>
        </form>
    </div>
</section>
