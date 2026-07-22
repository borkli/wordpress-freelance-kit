<?php
/**
 * Title: Medical RU doctors directory
 * Slug: wordpress-kit/medical-ru-doctors-directory
 * Categories: wordpress-kit
 * Description: Dedicated doctors directory with filter-ready specialist cards.
 *
 * @package WordPressKit
 */
?>
<!-- wp:group {"align":"full","className":"fk-section fk-directory-page","style":{"spacing":{"padding":{"top":"70px","right":"24px","bottom":"84px","left":"24px"}}},"layout":{"type":"constrained","wideSize":"1180px"}} -->
<div class="wp-block-group alignfull fk-section fk-directory-page" style="padding-top:70px;padding-right:24px;padding-bottom:84px;padding-left:24px">
	<div class="fk-directory-hero alignwide">
		<div>
			<h1>Выберите специалиста по направлению, опыту и ближайшей записи</h1>
			<p class="fk-section-lead">Каталог должен быстро отвечать на три вопроса: кто врач, чем занимается и когда можно попасть на прием.</p>
		</div>
	</div>

	<?php
	wordpress_kit_render_filter_bar(
		array(
			'scope'              => 'doctors',
			'class'              => 'fk-filter-bar--directory alignwide',
			'search_position'    => 'end',
			'search_placeholder' => 'Фамилия, услуга, симптом',
			'search_label'       => 'Поиск по врачам',
			'filters'            => array(
				array(
					'field'   => 'specialty',
					'label'   => 'Специальность',
					'current' => 'Все',
					'options' => array(
						array(
							'value' => '',
							'label' => 'Все',
						),
						array(
							'value' => 'dentistry',
							'label' => 'Стоматология',
						),
						array(
							'value' => 'diagnostics',
							'label' => 'Диагностика',
						),
						array(
							'value' => 'pediatrics',
							'label' => 'Педиатрия',
						),
						array(
							'value' => 'aesthetic',
							'label' => 'Эстетика',
						),
					),
				),
				array(
					'field'   => 'time',
					'label'   => 'Ближайшая запись',
					'current' => 'Любая',
					'options' => array(
						array(
							'value' => '',
							'label' => 'Любая',
						),
						array(
							'value' => 'today',
							'label' => 'Сегодня',
						),
						array(
							'value' => 'tomorrow',
							'label' => 'Завтра',
						),
						array(
							'value' => 'week',
							'label' => 'На этой неделе',
						),
					),
				),
			),
		)
	);
	?>

	<div class="fk-directory-grid alignwide">
		<article class="fk-doctor-card fk-doctor-card--directory" data-fk-filter="doctors" data-fk-specialty="dentistry" data-fk-time="today" data-fk-keywords="анна смирнова стоматолог терапевт лечение зубы гигиена боль">
			<figure class="fk-doctor-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/doctor-01.svg' ) ); ?>" alt="Плейсхолдер фотографии врача"></figure>
			<div class="fk-doctor-card__body">
				<h3>Анна Смирнова</h3>
				<p class="fk-doctor-specialty">Стоматолог-терапевт</p>
				<div class="fk-meta-row"><span>Стаж 12 лет</span><span>Сегодня 16:30</span></div>
				<p>Лечение без боли, профессиональная гигиена, первичный план лечения.</p>
			</div>
			<div class="fk-card-actions fk-card-actions--bottom"><a class="fk-primary-link" href="/#contact">Записаться</a></div>
		</article>
		<article class="fk-doctor-card fk-doctor-card--directory" data-fk-filter="doctors" data-fk-specialty="diagnostics" data-fk-time="today" data-fk-keywords="ирина волкова узи диагностика взрослые дети анализы">
			<figure class="fk-doctor-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/doctor-02.svg' ) ); ?>" alt="Плейсхолдер фотографии врача"></figure>
			<div class="fk-doctor-card__body">
				<h3>Ирина Волкова</h3>
				<p class="fk-doctor-specialty">Врач УЗИ</p>
				<div class="fk-meta-row"><span>Стаж 9 лет</span><span>Сегодня 18:00</span></div>
				<p>Диагностика взрослых и детей, результаты и рекомендации в день приема.</p>
			</div>
			<div class="fk-card-actions fk-card-actions--bottom"><a class="fk-primary-link" href="/#contact">Записаться</a></div>
		</article>
		<article class="fk-doctor-card fk-doctor-card--directory" data-fk-filter="doctors" data-fk-specialty="pediatrics" data-fk-time="tomorrow" data-fk-keywords="максим орлов педиатр дети вакцинация справки наблюдение">
			<figure class="fk-doctor-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/doctor-03.svg' ) ); ?>" alt="Плейсхолдер фотографии врача"></figure>
			<div class="fk-doctor-card__body">
				<h3>Максим Орлов</h3>
				<p class="fk-doctor-specialty">Педиатр</p>
				<div class="fk-meta-row"><span>Стаж 15 лет</span><span>Завтра 11:00</span></div>
				<p>Вакцинация, справки, наблюдение детей, спокойная коммуникация с родителями.</p>
			</div>
			<div class="fk-card-actions fk-card-actions--bottom"><a class="fk-primary-link" href="/#contact">Записаться</a></div>
		</article>
		<article class="fk-doctor-card fk-doctor-card--directory" data-fk-filter="doctors" data-fk-specialty="aesthetic" data-fk-time="week" data-fk-keywords="елена котова косметолог эстетическая медицина дерматология уход">
			<figure class="fk-doctor-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/doctor-04.svg' ) ); ?>" alt="Плейсхолдер фотографии врача"></figure>
			<div class="fk-doctor-card__body">
				<h3>Елена Котова</h3>
				<p class="fk-doctor-specialty">Косметолог</p>
				<div class="fk-meta-row"><span>Стаж 8 лет</span><span>На этой неделе</span></div>
				<p>Эстетическая медицина, план процедур, ограничения и уход после приема.</p>
			</div>
			<div class="fk-card-actions fk-card-actions--bottom"><a class="fk-primary-link" href="/#contact">Записаться</a></div>
		</article>
	</div>

	<p class="fk-empty-state alignwide" data-fk-empty="doctors" hidden>Врача не нашли. Попробуйте другое направление или оставьте заявку.</p>
</div>
<!-- /wp:group -->
