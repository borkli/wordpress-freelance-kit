<?php
/**
 * Title: Medical RU prices
 * Slug: wordpress-kit/medical-ru-prices
 * Categories: wordpress-kit
 * Description: Price preview with a working client-side filter.
 *
 * @package WordPressKit
 */
?>
<!-- wp:group {"align":"full","className":"fk-section fk-glow-section","style":{"spacing":{"padding":{"top":"78px","right":"24px","bottom":"78px","left":"24px"}}},"layout":{"type":"constrained","wideSize":"1180px"}} -->
<div class="wp-block-group alignfull fk-section fk-glow-section" id="prices" style="padding-top:78px;padding-right:24px;padding-bottom:78px;padding-left:24px">
	<div class="fk-split alignwide">
		<div class="fk-split__copy">
			<h2>Стоимость должна быть видна, но с медицинскими оговорками</h2>
			<p>Для РФ важно показать цены, но не обещать лишнего: финальная стоимость зависит от консультации, диагноза и плана лечения.</p>
			<a class="fk-outline-button" href="/?pagename=prices">Открыть весь прайс</a>
		</div>
		<div class="fk-form-card fk-price-panel">
			<?php
			wordpress_kit_render_filter_bar(
				array(
					'scope'              => 'prices',
					'class'              => 'fk-filter-bar--embedded',
					'search_placeholder' => 'Найти услугу или врача',
					'search_label'       => 'Поиск по прайсу',
				)
			);
			?>
			<div class="fk-price-row" data-fk-filter="prices" data-fk-keywords="консультация терапевта прием рекомендации обследование">
				<p><strong>Консультация терапевта</strong><br><span>Первичный прием, рекомендации, план обследования</span></p>
				<strong>от 2 500 ₽</strong>
			</div>
			<div class="fk-price-row" data-fk-filter="prices" data-fk-keywords="узи брюшной полости диагностика заключение">
				<p><strong>УЗИ брюшной полости</strong><br><span>Диагностика, заключение, рекомендации</span></p>
				<strong>от 3 200 ₽</strong>
			</div>
			<div class="fk-price-row" data-fk-filter="prices" data-fk-keywords="профессиональная гигиена стоматология чистка уход">
				<p><strong>Профессиональная гигиена</strong><br><span>Осмотр, чистка, рекомендации по уходу</span></p>
				<strong>от 5 900 ₽</strong>
			</div>
			<p class="fk-empty-state" data-fk-empty="prices" hidden>Ничего не нашли. Попробуйте другой запрос или оставьте заявку администратору.</p>
			<p class="fk-note">Прайс не является публичной офертой. Точную стоимость подтвердит администратор после консультации.</p>
		</div>
	</div>
</div>
<!-- /wp:group -->
