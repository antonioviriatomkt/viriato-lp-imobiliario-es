<?php /* Perguntas frequentes (texto em FAQS, inc/config.php). Mesmo markup de
 * viriato.com.pt/landing/pt: ul.areas.new.closable, aberto/fechado pelo main.js. */ ?>
    <section class="list new" id="faq">
        <header>
            <h2>Perguntas frequentes</h2>
            <ul class="areas new closable noscroll">
<?php foreach (array_filter(FAQS) as $pergunta => $resposta): ?>
                <li>
                    <button type="button">
                        <picture class="hidden"></picture>
                        <span><?= e($pergunta) ?></span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p><?= e($resposta) ?></p></div>
                </li>
<?php endforeach; ?>
            </ul>
        </header>
    </section>
