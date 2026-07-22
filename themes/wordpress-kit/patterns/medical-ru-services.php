<?php
/**
 * Title: Medical RU services
 * Slug: wordpress-kit/medical-ru-services
 * Categories: wordpress-kit
 * Description: Russian-market service cards with a working client-side filter.
 *
 * @package WordPressKit
 */
?>
<!-- wp:group {"align":"full","className":"fk-section fk-section--directions","style":{"spacing":{"padding":{"top":"78px","right":"24px","bottom":"84px","left":"24px"}}},"layout":{"type":"constrained","wideSize":"1180px"}} -->
<div class="wp-block-group alignfull fk-section fk-section--directions" id="services" style="padding-top:78px;padding-right:24px;padding-bottom:84px;padding-left:24px">
	<div class="fk-section-head fk-section-head--center alignwide">
		<div>
			<h2>Пациент должен понять, куда нажать, за 5 секунд</h2>
			<p class="fk-section-lead">Сначала показываем понятные входы в клинику: лечение, диагностика, детские врачи, чекапы и эстетика. В реальном проекте эти карточки можно связать с услугами и врачами.</p>
		</div>
		<div class="fk-search-control" data-fk-search="services">
			<span class="fk-search-control__icon" aria-hidden="true">
				<svg viewBox="0 0 24 24" focusable="false"><path d="M10.8 5.2a5.6 5.6 0 1 1 0 11.2 5.6 5.6 0 0 1 0-11.2Zm0 2.2a3.4 3.4 0 1 0 0 6.8 3.4 3.4 0 0 0 0-6.8Zm4.8 7.1 3.2 3.2-1.6 1.6-3.2-3.2 1.6-1.6Z"/></svg>
			</span>
			<input type="search" placeholder="Имплантация, УЗИ, педиатр, анализы" aria-label="Поиск по направлениям">
		</div>
	</div>

	<div class="fk-card-grid fk-card-grid--3 alignwide">
		<article class="fk-direction-card" data-fk-filter="services" data-fk-keywords="стоматология лечение имплантация ортодонтия зубы гигиена">
			<div class="fk-direction-card__top"><span class="fk-direction-card__number">01</span><span class="fk-badge">Стоматология</span></div>
			<h3>Лечение, имплантация, ортодонтия</h3>
			<p>Карточки услуг, цены от, врачи направления и понятный путь до записи.</p>
			<ul class="fk-mini-list"><li>терапия и гигиена</li><li>имплантация</li><li>ортодонтия</li></ul>
			<a class="fk-card-link" href="/#prices">Смотреть услуги →</a>
		</article>
		<article class="fk-direction-card" data-fk-filter="services" data-fk-keywords="диагностика узи анализы чекапы обследование">
			<div class="fk-direction-card__top"><span class="fk-direction-card__number">02</span><span class="fk-badge">Диагностика</span></div>
			<h3>УЗИ, анализы, чекапы</h3>
			<p>Подготовка, сроки результатов, расшифровка и запись на ближайшее время.</p>
			<ul class="fk-mini-list"><li>результаты в день приема</li><li>подготовка к УЗИ</li><li>комплексные программы</li></ul>
			<a class="fk-card-link" href="/#prices">Смотреть услуги →</a>
		</article>
		<article class="fk-direction-card" data-fk-filter="services" data-fk-keywords="специалисты терапевт педиатр дерматолог врач прием">
			<div class="fk-direction-card__top"><span class="fk-direction-card__number">03</span><span class="fk-badge">Специалисты</span></div>
			<h3>Терапевт, педиатр, дерматолог</h3>
			<p>Фильтр по врачу, опыту, направлению и ближайшему времени приема.</p>
			<ul class="fk-mini-list"><li>дети и взрослые</li><li>прием сегодня</li><li>повторная запись</li></ul>
			<a class="fk-card-link" href="/?pagename=specialists">Смотреть услуги →</a>
		</article>
	</div>

	<p class="fk-empty-state alignwide" data-fk-empty="services" hidden>Ничего не нашли. Попробуйте “стоматология”, “УЗИ” или “педиатр”.</p>
</div>
<!-- /wp:group -->
