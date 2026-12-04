<?php /* Formulário de contacto (envia para o endpoint do site principal). */ ?>
<section class="contacto new">
    <div class="contain">
        <header>
            <h3>Fale connosco</h3>
            <p class="contacts">
                <strong>José Viriato</strong> · CEO<br>
                <a class="gemail" data-origem="formulario" href="mailto:joseviriato@viriato.com.pt">joseviriato@viriato.com.pt</a><br>
                <a class="gwhatsapp" data-origem="formulario" target="_blank" href="https://wa.me/351966226908?text=">WhatsApp +351 966 226 908</a><br><br>
                <strong>António Dias</strong> · Digital Marketing Strategist<br>
                <a class="gemail" data-origem="formulario" href="mailto:antoniodias@viriato.com.pt">antoniodias@viriato.com.pt</a><br>
                <a class="gwhatsapp" data-origem="formulario" target="_blank" href="https://wa.me/351939905223?text=">WhatsApp +351 939 905 223</a>
            </p>
        </header>
        <form id="contactoForm" method="post" enctype="multipart/form-data" action="<?= e(FORM_ACTION) ?>" class="cometo" data-name="contacto" data-area="contacto">
                        <input type="hidden" name="utm" value="">
            <input type="hidden" name="utmmedium" value="">
            <input type="hidden" name="utmcampaign" value="">
            <input type="hidden" name="utmcontent" value="">
            <input type="hidden" name="utmterm" value="">
            <input type="hidden" name="gclid" value="">
            <input type="hidden" name="wbraid" value="">
            <input type="hidden" name="gbraid" value="">
            <input type="hidden" name="wasSent" value="<?= defined('WAS_SENT') ? WAS_SENT : bin2hex(random_bytes(16)) ?>">
            <input id="action" name="action" type="hidden" value="landing" />
            <input id="contacto-recaptcha" type="hidden" name="g-recaptcha-response" value="" />
            <div class="input half">
                <label for="name">Nome <span class="req" aria-hidden="true">*</span></label>
                <input id="name" name="name" type="text" autocomplete="name" required />
            </div>
            <div class="input half">
                <label for="company">Empresa <span class="req" aria-hidden="true">*</span></label>
                <input id="company" name="company" type="text" autocomplete="organization" required />
            </div>
            <div class="input half">
                <label for="email">Email profissional <span class="req" aria-hidden="true">*</span></label>
                <input id="email" name="email" type="email" autocomplete="email" required />
            </div>
            <div class="input half">
                <label for="tel">Telefone / WhatsApp</label>
                <input id="tel" name="tel" type="tel" inputmode="tel" autocomplete="tel" placeholder="+351"/>
            </div>
            <div class="input half">
                <label for="services">De que serviço precisa? <span class="req" aria-hidden="true">*</span></label>
                <select id="services" name="services" required>
                    <option selected disabled value="">Selecione uma opção...</option>
                    <option value="Launch">Launch</option>
                    <option value="Growth">Growth</option>
                    <option value="Experience">Experience</option>
                    <option value="Ainda não sei">Ainda não sei</option>
                </select>
            </div>
            <div class="input half">
                <label for="when">Quando precisa?</label>
                <select id="when" name="when">
                    <option selected disabled value="">Selecione uma opção...</option>
                    <option value="Em menos de 2 semanas">Em menos de 2 semanas</option>
                    <option value="Em 2–4 semanas">Em 2–4 semanas</option>
                    <option value="Em 1–2 meses">Em 1–2 meses</option>
                    <option value="Em mais de 2 meses">Em mais de 2 meses</option>
                    <option value="Ainda não tenho uma data">Ainda não tenho uma data</option>
                </select>
            </div>
            <div class="input">
                <label for="project">Projeto e localização</label>
                <input id="project" name="project" type="text" placeholder="Nome, cidade ou país" />
            </div>
            <div class="input">
                <label for="msg">Fale-nos sobre o projeto</label>
                <textarea id="msg" name="msg" placeholder="Conte-nos o que pretende alcançar, em que fase está o projeto e qualquer informação que nos ajude a compreendê-&#8288;lo."></textarea>
            </div>
            <label id="gdprlabel" for="gdpr"><input id="gdpr" name="gdpr" type="checkbox" required/>Li e aceito a <a target="_blank" href="https://viriato.com.pt/pt/politica-de-privacidade">Política de Privacidade</a>.<span class="req" aria-hidden="true">&nbsp;*</span></label>
            <input type="submit" value="Enviar projeto" />
            <p class="recaptcha">This site is protected by reCAPTCHA and the Google <a target="_blank" href="https://policies.google.com/privacy">Privacy Policy</a> and <a target="_blank" href="https://policies.google.com/terms">Terms of Service</a> apply.</p>
        </form>
    </div>
</section>