<?php /* Barra de navegação. Na landing só tem o WhatsApp; nas páginas de serviço tem também "Entre em contacto" e o link para a versão espanhola. */ ?>
<nav id="nav" class="new">
    <div class="container">
        <a title="Virtual Solutions powered by VIRIATO" href="./" class="logo">
            <svg version="1.1" id="viriato" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 126 126" xml:space="preserve"  nonce="<?= NONCE ?>">
            <path d="M73.1,26.8l33.3,14L95.1,55.9L73.1,26.8z M52.7,0.1L42.3,13.6L84.5,70l-31.1,41.3L11.2,55.1l-11,14.7L46,131h13.8l35.2-46.8 l20.4,26.5L125.7,97l-20-27l17.5-23.3l-5.9-20.5L52.7,0.1z"/>
        </svg>
        </a>
        <ul class="landing">
<?php if (empty($pagina['landing'])): ?>
            <li><a class="goto highlight landing" data-evento="click_contacto" data-origem="cabecalho" href="#contactoForm">Entre em contacto</a></li>
<?php endif; ?>
            <li><a class="primary gwhatsapp" data-origem="cabecalho" target="_blank" href="https://wa.me/351936159750?text="><svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><path d='M3.516 3.516c4.686-4.686 12.284-4.686 16.97 0s4.686 12.283 0 16.97a12 12 0 0 1-13.754 2.299l-5.814.735a.392.392 0 0 1-.438-.44l.748-5.788A12 12 0 0 1 3.517 3.517zm3.61 17.043.3.158a9.85 9.85 0 0 0 11.534-1.758c3.843-3.843 3.843-10.074 0-13.918s-10.075-3.843-13.918 0a9.85 9.85 0 0 0-1.747 11.554l.16.303-.51 3.942a.196.196 0 0 0 .219.22zm6.534-7.003-.933 1.164a9.84 9.84 0 0 1-3.497-3.495l1.166-.933a.79.79 0 0 0 .23-.94L9.561 6.96a.79.79 0 0 0-.924-.445l-2.023.524a.797.797 0 0 0-.588.88 11.754 11.754 0 0 0 10.005 10.005.797.797 0 0 0 .88-.587l.525-2.023a.79.79 0 0 0-.445-.923L14.6 13.327a.79.79 0 0 0-.94.23z'/></svg> <span>Whatsapp</span></a></li>
<?php if (empty($pagina['landing'])): ?>
            <li><a class="lang notranslate" title="Español" href="https://viriato.com.pt/landing/es">es</a></li>
<?php endif; ?>
        </ul>
    </div>
</nav>
