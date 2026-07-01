<?php
/**
 * Title: Medical RU doctors
 * Slug: freelance-kit/medical-ru-doctors
 * Categories: freelance-kit
 * Description: Specialist showcase with portrait placeholders and booking CTA.
 *
 * @package FreelanceKit
 */
?>
<!-- wp:group {"align":"full","className":"fk-section fk-doctors-showcase","style":{"spacing":{"padding":{"top":"84px","right":"24px","bottom":"88px","left":"24px"}}},"layout":{"type":"constrained","wideSize":"1180px"}} -->
<div class="wp-block-group alignfull fk-section fk-doctors-showcase" id="doctors" style="padding-top:84px;padding-right:24px;padding-bottom:88px;padding-left:24px">
	<div class="fk-showcase-head alignwide">
		<div>
			<h2>Врач должен продавать доверие еще до клика</h2>
			<p class="fk-section-lead">На главной показываем не весь каталог, а сильную витрину: имя, специализация, стаж, ближайшая запись и понятная кнопка.</p>
		</div>
		<a class="fk-outline-button" href="/?pagename=specialists">Все врачи</a>
	</div>

	<div class="fk-card-grid fk-card-grid--3 alignwide">
		<article class="fk-doctor-card fk-doctor-card--featured">
			<a class="fk-card-cover" href="/?pagename=specialists" aria-label="Открыть карточку врача Анна Смирнова"></a>
			<figure class="fk-doctor-photo fk-doctor-photo--large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/doctor-01.svg' ) ); ?>" alt="Плейсхолдер фотографии врача"></figure>
			<div class="fk-doctor-card__body">
				<h3>Анна Смирнова</h3>
				<p class="fk-doctor-specialty">Стоматолог-терапевт</p>
				<div class="fk-meta-row"><span>Стаж 12 лет</span><span>Сегодня 16:30</span></div>
				<p>Лечение без боли, гигиена, первичный план лечения и понятные рекомендации после приема.</p>
				<div class="fk-card-actions"><a class="fk-primary-link" href="/#contact">Записаться</a></div>
			</div>
		</article>
		<article class="fk-doctor-card fk-doctor-card--featured">
			<a class="fk-card-cover" href="/?pagename=specialists" aria-label="Открыть карточку врача Ирина Волкова"></a>
			<figure class="fk-doctor-photo fk-doctor-photo--large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/doctor-02.svg' ) ); ?>" alt="Плейсхолдер фотографии врача"></figure>
			<div class="fk-doctor-card__body">
				<h3>Ирина Волкова</h3>
				<p class="fk-doctor-specialty">Врач УЗИ</p>
				<div class="fk-meta-row"><span>Стаж 9 лет</span><span>Результаты в день приема</span></div>
				<p>Диагностика взрослых и детей, подготовка к исследованию и спокойное объяснение результата.</p>
				<div class="fk-card-actions"><a class="fk-primary-link" href="/#contact">Записаться</a></div>
			</div>
		</article>
		<article class="fk-doctor-card fk-doctor-card--featured">
			<a class="fk-card-cover" href="/?pagename=specialists" aria-label="Открыть карточку врача Максим Орлов"></a>
			<figure class="fk-doctor-photo fk-doctor-photo--large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/doctor-03.svg' ) ); ?>" alt="Плейсхолдер фотографии врача"></figure>
			<div class="fk-doctor-card__body">
				<h3>Максим Орлов</h3>
				<p class="fk-doctor-specialty">Педиатр</p>
				<div class="fk-meta-row"><span>Стаж 15 лет</span><span>Прием завтра</span></div>
				<p>Вакцинация, справки, наблюдение детей и понятный маршрут для родителей после приема.</p>
				<div class="fk-card-actions"><a class="fk-primary-link" href="/#contact">Записаться</a></div>
			</div>
		</article>
	</div>
</div>
<!-- /wp:group -->
