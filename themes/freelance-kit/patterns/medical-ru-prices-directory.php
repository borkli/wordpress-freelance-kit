<?php
/**
 * Title: Medical RU prices directory
 * Slug: freelance-kit/medical-ru-prices-directory
 * Categories: freelance-kit
 * Description: Dedicated prices page with service filtering.
 *
 * @package FreelanceKit
 */
?>
<!-- wp:group {"align":"full","className":"fk-section fk-glow-section","style":{"spacing":{"padding":{"top":"64px","right":"24px","bottom":"72px","left":"24px"}}},"layout":{"type":"constrained","wideSize":"1180px"}} -->
<div class="wp-block-group alignfull fk-section fk-glow-section" style="padding-top:64px;padding-right:24px;padding-bottom:72px;padding-left:24px">
	<div class="fk-section-head fk-section-head--prices alignwide">
		<div>
			<h1>Цены по направлениям с быстрым поиском</h1>
		</div>
	</div>

	<?php
	freelance_kit_render_filter_bar(
		array(
			'scope'              => 'prices',
			'class'              => 'fk-filter-bar--prices alignwide',
			'search_position'    => 'end',
			'search_placeholder' => 'Поиск: консультация, УЗИ, чистка',
			'search_label'       => 'Поиск по полному прайсу',
			'filters'            => array(
				array(
					'field'   => 'category',
					'label'   => 'Направление',
					'current' => 'Все услуги',
					'options' => array(
						array(
							'value' => '',
							'label' => 'Все услуги',
						),
						array(
							'value' => 'consultation',
							'label' => 'Консультации',
						),
						array(
							'value' => 'diagnostics',
							'label' => 'Диагностика',
						),
						array(
							'value' => 'dentistry',
							'label' => 'Стоматология',
						),
						array(
							'value' => 'aesthetic',
							'label' => 'Эстетика',
						),
					),
				),
			),
		)
	);
	?>

	<div class="fk-form-card fk-price-panel alignwide">
		<div class="fk-price-row" data-fk-filter="prices" data-fk-category="consultation" data-fk-keywords="консультация терапевта прием">
			<p><strong>Консультация терапевта</strong><br><span>Первичный прием, рекомендации, план обследования</span></p>
			<strong>от 2 500 ₽</strong>
		</div>
		<div class="fk-price-row" data-fk-filter="prices" data-fk-category="consultation" data-fk-keywords="консультация педиатра дети">
			<p><strong>Консультация педиатра</strong><br><span>Осмотр, рекомендации, справки, план наблюдения</span></p>
			<strong>от 2 900 ₽</strong>
		</div>
		<div class="fk-price-row" data-fk-filter="prices" data-fk-category="diagnostics" data-fk-keywords="узи брюшной полости диагностика">
			<p><strong>УЗИ брюшной полости</strong><br><span>Диагностика, заключение, рекомендации</span></p>
			<strong>от 3 200 ₽</strong>
		</div>
		<div class="fk-price-row" data-fk-filter="prices" data-fk-category="dentistry" data-fk-keywords="стоматология гигиена чистка зубы">
			<p><strong>Профессиональная гигиена</strong><br><span>Осмотр, чистка, рекомендации по уходу</span></p>
			<strong>от 5 900 ₽</strong>
		</div>
		<div class="fk-price-row" data-fk-filter="prices" data-fk-category="aesthetic" data-fk-keywords="косметолог консультация уход">
			<p><strong>Консультация косметолога</strong><br><span>Осмотр, план процедур, домашний уход</span></p>
			<strong>от 2 700 ₽</strong>
		</div>
		<p class="fk-empty-state" data-fk-empty="prices" hidden>Ничего не нашли. Оставьте заявку, администратор подскажет услугу.</p>
		<p class="fk-note">Цены демонстрационные. Для реального проекта нужно подключить прайс из CMS, таблицы или CPT.</p>
	</div>
</div>
<!-- /wp:group -->
