<?php wp_footer(); ?>


<footer id="footer">
	<div class="container">
		<div class="row footer align-items-start">
			<div class="col col-md-6 col-lg-3 d-flex flex-column">
				<a href="<?php
    echo home_url("/");
    $footer_logo = get_field("footer_logo", 5);
    ?>">
					<img src="<?php echo esc_url($footer_logo["url"]); ?>" alt="<?php echo esc_attr($footer_logo["alt"]); ?>" loading="lazy" decoding="async" />
				</a>
				<div class="footer-company">
					<p class="string-ryazan-footer">ООО Рязанская<br>домофонная компания</p>
					<p class="string-ryazan-footer">390046, г.&nbsp;Рязань, ул.&nbsp;Есенина,<br>д.&nbsp;116/1, пом.&nbsp;12</p>
					<p class="string-ryazan-footer">ИНН 6234057300</p>
					<p class="string-ryazan-footer">ОГРН 1086234008585</p>
					<p class="copyright text-start">© РДК, <?php echo date("Y"); ?></p>
				</div>
			</div>

			<div class="col-12 col-md-6 col-lg-3">
				<?php wp_nav_menu([
    	"theme_location" => "domofontwo_footer_menu_pages",
    	"depth" => 1, // 1 = no dropdowns, 2 = with dropdowns.
    ]); ?>
			</div>

			<div class="col col-md-6 col-lg-3">
				<?php wp_nav_menu([
    	"theme_location" => "domofontwo_footer_menu_products",
    	"depth" => 1, // 1 = no dropdowns, 2 = with dropdowns.
    ]); ?>
			</div>

			<div class="col-12 col-md-6 col-lg-3 text-start text-lg-end footer-end">
				<div class="">
					<p class="chasy pt-2 fw-bold mb-0 lh-1">Отдел продаж:</p>
					<p class="chasy pt-1 m-0">Пн–Пт: с 8:30 до 17:00</p>
					<p class="tel-header pt-1 mb-0">
						<a href="tel:+74912202526">8 (4912) 20-25-26</a>
					</p>
					<a href="https://t.me/RDK62" class="d-flex justify-content-start justify-content-lg-end align-items-center gap-2 lh-1 mb-3 social-links">
						<img src="https://domofon62.ru/wp-content/themes/domoftwo/img/ico/telegram-ico.svg" alt="" width="43" height="43" loading="lazy" />
						<p class="chasy fw-bold p-0 m-0">@RDK62</p>
					</a>
				</div>

				<div class="">
					<p class="chasy pt-2 fw-bold mb-0 lh-1">Служба поддержки:</p>
					<p class="chasy pt-1 m-0">Пн–Пт: с 8:30 до 17:00</p>
					<p class="tel-header pt-1 mb-0">
						<a href="tel:+74912255046">8 (4912) 25-50-46</a>
					</p>
					<a href="https://t.me/RDK62bot" class="d-flex justify-content-start justify-content-lg-end align-items-center gap-2 lh-1 mb-3 social-links">
						<img src="https://domofon62.ru/wp-content/themes/domoftwo/img/ico/telegram-ico.svg" alt="" width="43" height="43" loading="lazy" />
						<p class="chasy fw-bold p-0 m-0">@RDK62bot</p>
					</a>
				</div>
			</div>

			<!-- 			<div class="col-12 col-md-6 col-lg-3">
				<div class="d-flex flex-column">
					<div class="me-lg-3 mt-3 mt-md-auto">
						<p class="chasy-footer"><?php
      $header_hours = get_field("header_hours", 5);
      echo $header_hours;
      ?></p>
						<p class="tel-footer">
							<a href="tel:+<?php
       $header_phone = get_field("header_phone", 5);
       $phone = preg_replace("/\D+/", "", $header_phone);
       echo $phone;
       ?>"><?php echo $header_phone; ?></a>
						</p>
					</div>
					<a href="#" data-bs-toggle="modal" data-bs-target="#dostupModal"><div class="action-btn"><?php
     $header_btn_text = get_field("header_btn_text", 5);
     echo $header_btn_text;
     ?></div></a>
				</div>
			</div> -->
		</div>

		<div class="footer-bottom d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3">
			<div>
				<iframe src="https://yandex.ru/sprav/widget/rating-badge/1026973892?type=rating" width="150" height="50" style="border:0;display:block" loading="lazy" title="Рейтинг в Яндекс Справочнике"></iframe>
			</div>
			<div class="d-flex flex-wrap flex-xl-nowrap align-items-center gap-3 footer-apps">
				<p class="string-ryazan-footer m-0">Скачать приложение Provizor:</p>
				<div class="d-flex gap-3">
					<a href="https://apps.apple.com/ru/app/provizortech-%D1%83%D0%BC%D0%BD%D1%8B%D0%B9-%D0%B4%D0%BE%D0%BC%D0%BE%D1%84%D0%BE%D0%BD/id1584167736" target="_blank" rel="noopener">
						<img src="<?php echo get_template_directory_uri(); ?>/img/ico/app-store-badge.png" alt="Скачать Provizor в App Store" width="140" height="50" loading="lazy" decoding="async" />
					</a>
					<a href="https://play.google.com/store/apps/details?id=com.rightside.provizor&amp;hl=ru" target="_blank" rel="noopener">
						<img src="<?php echo get_template_directory_uri(); ?>/img/ico/google-play-badge.png" alt="Скачать Provizor в Google Play" width="140" height="50" loading="lazy" decoding="async" />
					</a>
				</div>
			</div>
			<div>
				<button type="button" class="btn-reset" data-bs-toggle="modal" data-bs-target="#dostupModal">
					<span class="action-btn">Получить доступ</span>
				</button>
			</div>
		</div>


		<!-- Order product -->
		<div class="modal fade" id="productModal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="productModalLabel" aria-hidden="true">
			<div class="popups modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<p class="product-modal-title" id="productModalLabel">Заказ товара</p>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<p class="h5 text-center product-modal-name">Наименование продукта</p>
						<p id="modalProduct" class="text-center">
							<?php
/* 
								if ( is_product() == true ) {
									global $product; 
									if ( ! is_a( $product, 'WC_Product' ) ) {
										$product = wc_get_product( get_the_id() );
									}
									echo $product->get_name();
									$product = wc_get_product( get_the_ID() );
									
								} */
?>
							<script>
								function getName( name ) {
									let productName = name;
									document.getElementById('modalProduct').innerHTML = name;
									document.getElementById('product-title').value = name; 
								}
							</script>
						</p>
						<div class="text-center"><?php echo do_shortcode('[contact-form-7 id="372" title="Форма заказ товара"]'); ?></div>
					</div>
				</div>
			</div>
		</div>
		<!-- End order product -->


		<!-- Service Modal -->
		<div class="modal fade" id="serviceModal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="serviceModalLabel" aria-hidden="true">
			<div class="popups modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<p class="product-modal-title" id="serviceModalLabel">Заказ услуги</p>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<p class="h5 text-center product-modal-name">Наименование услуги:</p>
						<p class="text-center" id="serviceModalName"><?php echo the_title(); ?></p>
						<div class="text-center"><?php echo do_shortcode('[contact-form-7 id="3628" title="Форма заказа услуги"]'); ?></div>
					</div>
				</div>
			</div>
		</div>
		<!-- Service Modal -->

		<!-- Check Connection Modal -->
		<div class="modal fade" id="checkConnectionModal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="checkConnectionModalLabel" aria-hidden="true">
			<div class="popups modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<p class="product-modal-title" id="checkConnectionModalLabel">Проверить подключение</p>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<?php echo do_shortcode('[contact-form-7 id="14bc33d" title="Форма проверить подключение"]'); ?>
					</div>
				</div>
			</div>
		</div>
		<!-- /Check Connection Modal -->

	</div>
</footer>

<!-- Check Connection Banner -->
<!-- <div class="check-connection-banner">
	<div class="container ">
		<div class="row align-items-center">
			<div class="col-7 col-md-7">
				<p class="check-connection-banner-text mb-0">Проверить возможность подключения</p>
			</div>
			<div class="col-5 col-md-3 offset-md-2 d-flex justify-content-end">
				<button class="btn check-connection-banner-btn w-100" data-bs-toggle="modal" data-bs-target="#checkConnectionModal">
					Проверить
				</button>
			</div>
		</div>
	</div>
</div> -->
<!-- /Check Connection Banner -->


<!-- Messengers button HTML -->
<div class="callback-button-wrapper">
	<div id="callbackBtn" class="callback-button" onclick="callbackButtonClick();">
		<div id="btnIco" class="callback-button-ico"></div>
	</div>

	<div id="phoneBtn" class="callback-phone-button" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-custom-class="custom-tooltip" data-bs-title="Позвонить">
		<a href="tel:+74912202526" aria-label="Позвонить">
			<div class="callback-phone-button-ico"></div>
		</a>
	</div>

	<div id="telegramBtn" class="callback-telegram-button" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-custom-class="custom-tooltip" data-bs-title="Telegram">
		<a href="https://t.me/RDK62" target="_blank" aria-label="Написать в Telegram">
			<div class="callback-telegram-button-ico"></div>
		</a>
	</div>

	<div id="maxBtn" class="callback-max-button" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-custom-class="custom-tooltip" data-bs-title="Max">
		<a href="https://max.ru/u/f9LHodD0cOLZZyzCRSgC20bcwhS53ABn_XtE6wNl4P3U8QdlFcBWkzm-O-w" target="_blank" rel="noopener" aria-label="Написать в MAX">
			<div class="callback-max-button-ico"></div>
		</a>
	</div>
</div>
<!-- /Messengers button HTML -->

<!-- Messengers button JS -->
<script src="<?php echo get_template_directory_uri(); ?>/js/messengers-button.js"></script>


<!-- Bootstrap Last Version -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>


<!-- Theme JS -->
<script src="<?php echo get_template_directory_uri(); ?>/js/theme.js"></script>


<!-- Telephone number mask -->
<script src="<?php echo get_template_directory_uri(); ?>/js/inputmask.min.js"></script>
<script>
	var telMask = document.getElementsByClassName("telMask");
	var im = new Inputmask("+7(999)999-99-99");
	im.mask(telMask);
</script>


<!-- Всплывающая форма Политики конфиденциальности -->
<div class="popup-form form-content py-3" id="popupForm">
	<div class="container">
		<div class="row justify-content-center align-items-center">
			<div class="col-md-9">
				<p class="mb-md-0">
					Пользуясь сайтом вы соглашаетесь с <a href="https://domofon62.ru/docs/Privacy-Policy.pdf" target="_blank" rel="noopener">политикой конфиденциальности</a> и <a href="https://domofon62.ru/docs/Consent-to-the-processing-of-personal-data.pdf" target="_blank" rel="noopener">обработкой персональных данных</a>.
				</p>
			</div>
			<div class="col-md-3 text-md-center">
				<button id="closeBtn" class="btn action-btn">Согласен</button>
			</div>
		</div>
	</div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const popupForm = document.getElementById('popupForm');
        const closeBtn = document.getElementById('closeBtn');

        function shouldShowPopup() {
            const lastClosed = localStorage.getItem('popupLastClosed');
            if (!lastClosed) return true;
            const now = new Date().getTime();
            return now - parseInt(lastClosed) > 10800000;
        }

        if (shouldShowPopup()) {
            setTimeout(() => {
                popupForm.classList.add('active');
            }, 3000);
        }

        function closePopup() {
            popupForm.classList.remove('active');
            localStorage.setItem('popupLastClosed', new Date().getTime().toString());
        }

        closeBtn.addEventListener('click', closePopup);
    });
</script>
<!-- /Всплывающая форма Политики конфиденциальности -->

<!-- Yandex.Metrika counter -->
<script type="text/javascript">
	// Очередь ym доступна сразу, сам tag.js грузится при первом действии пользователя или через 5 с
	window.ym = window.ym || function(){(window.ym.a = window.ym.a || []).push(arguments)};
	window.ym.l = 1 * new Date();

	(function () {
		var loaded = false;
		var events = ['scroll', 'mousemove', 'touchstart', 'keydown', 'click'];
		function loadMetrika() {
			if (loaded) return;
			loaded = true;
			events.forEach(function (e) { window.removeEventListener(e, loadMetrika); });
			var s = document.createElement('script');
			s.async = true;
			s.src = 'https://mc.yandex.ru/metrika/tag.js';
			document.head.appendChild(s);
		}
		events.forEach(function (e) { window.addEventListener(e, loadMetrika, { passive: true, once: true }); });
		setTimeout(loadMetrika, 5000);
	})();

	ym(45523608, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true,
        webvisor:true
	});
</script>
<noscript>
	<div><img src="https://mc.yandex.ru/watch/45523608" style="position:absolute; left:-9999px;" alt="" /></div>
</noscript>
<!-- /Yandex.Metrika counter -->


<!-- Send YM target -->
<script>
	document.addEventListener( 'wpcf7mailsent', function( event ) {
		if ( event.detail.contactFormId == "372" ) { 
			ym(45523608,'reachGoal','form-target');
			console.log('Заказ товара');
		}
		if ( event.detail.contactFormId == "3628" ) { 
			ym(45523608,'reachGoal','form-target');
			console.log('Заказ услуги!');
		}
	}, false );
</script>
<!-- End send YM target -->

<!-- <?php include get_template_directory() . "/inc/snowflake/snowflake.php"; ?> -->

</body>

</html>