<?php
/**
 * Title: Medical carousel variants
 * Slug: freelance-kit/switch-cards
 * Categories: freelance-kit, call-to-action
 * Description: Three reusable medical carousel variants with image-led slides and dot navigation.
 *
 * @package FreelanceKit
 */

$slides = array(
	array(
		'id'        => 'prevention',
		'image'     => get_theme_file_uri( 'assets/images/carousel/clinic-consult.jpg' ),
		'alt'       => 'Современный стоматологический кабинет',
		'kicker'    => 'Профилактика',
		'title'     => 'Комплексная гигиена и спокойный план ухода',
		'text'      => 'Осмотр, профессиональная чистка и рекомендации врача без спешки и лишних назначений.',
		'primary'   => 'Записаться',
		'secondary' => 'Подробнее',
	),
	array(
		'id'        => 'diagnostics',
		'image'     => get_theme_file_uri( 'assets/images/carousel/dental-care.jpg' ),
		'alt'       => 'Стоматолог изучает снимки перед планированием лечения',
		'kicker'    => 'Диагностика',
		'title'     => 'Понятное лечение начинается с точной диагностики',
		'text'      => 'Показываем снимки, объясняем варианты и фиксируем следующий шаг до начала лечения.',
		'primary'   => 'Получить план',
		'secondary' => 'Этапы лечения',
	),
	array(
		'id'        => 'installment',
		'image'     => get_theme_file_uri( 'assets/images/carousel/medical-team.jpg' ),
		'alt'       => 'Светлый медицинский кабинет для приема пациентов',
		'kicker'    => 'Рассрочка',
		'title'     => 'Лечение сейчас, оплата частями',
		'text'      => 'Смета, сроки и варианты оплаты в одном понятном плане, который можно спокойно обсудить.',
		'primary'   => 'Узнать условия',
		'secondary' => 'Задать вопрос',
	),
	array(
		'id'        => 'team',
		'image'     => get_theme_file_uri( 'assets/images/carousel/diagnostics.jpg' ),
		'alt'       => 'Команда врачей в операционной',
		'kicker'    => 'Команда',
		'title'     => 'Врачи рядом на каждом этапе лечения',
		'text'      => 'Пациент понимает, кто ведет лечение, за что отвечает врач и когда ждать следующий результат.',
		'primary'   => 'Выбрать врача',
		'secondary' => 'Смотреть опыт',
	),
);

$variants = array(
	array(
		'id'       => 'cinematic',
		'label'    => 'Вариант 01',
		'title'    => 'Фото на весь экран',
		'class'    => 'fk-carousel--cinematic',
		'interval' => '5600',
	),
	array(
		'id'       => 'contained',
		'label'    => 'Вариант 02',
		'title'    => 'Аккуратный баннер',
		'class'    => 'fk-carousel--contained',
		'interval' => '5200',
	),
	array(
		'id'       => 'split',
		'label'    => 'Вариант 03',
		'title'    => 'Спокойный split',
		'class'    => 'fk-carousel--split',
		'interval' => '6000',
	),
);
?>
<section class="alignfull fk-section fk-switch-screen" id="switch-cards">
	<div class="fk-carousel-showcase">
		<?php foreach ( $variants as $variant ) : ?>
			<div class="fk-carousel-demo">
				<div class="fk-carousel-demo__label">
					<span><?php echo esc_html( $variant['label'] ); ?></span>
					<strong><?php echo esc_html( $variant['title'] ); ?></strong>
				</div>

				<div class="fk-carousel <?php echo esc_attr( $variant['class'] ); ?>" data-fk-switcher data-fk-switcher-interval="<?php echo esc_attr( $variant['interval'] ); ?>">
					<div class="fk-carousel__slides">
						<?php foreach ( $slides as $index => $slide ) : ?>
							<?php $slide_id = 'carousel-' . $variant['id'] . '-' . $slide['id']; ?>
							<article class="fk-carousel__slide" id="<?php echo esc_attr( $slide_id ); ?>" data-fk-switch-panel="<?php echo esc_attr( $slide_id ); ?>" <?php echo 0 === $index ? '' : 'hidden'; ?>>
								<img class="fk-carousel__image" src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php echo esc_attr( $slide['alt'] ); ?>" loading="<?php echo 0 === $index ? 'eager' : 'lazy'; ?>">
								<div class="fk-carousel__shade" aria-hidden="true"></div>
								<div class="fk-carousel__content">
									<span class="fk-carousel__kicker"><?php echo esc_html( $slide['kicker'] ); ?></span>
									<h2><?php echo esc_html( $slide['title'] ); ?></h2>
									<p><?php echo esc_html( $slide['text'] ); ?></p>
									<div class="fk-carousel__actions">
										<a class="fk-carousel__button fk-carousel__button--primary" href="#contact"><?php echo esc_html( $slide['primary'] ); ?></a>
										<a class="fk-carousel__button fk-carousel__button--secondary" href="#services"><?php echo esc_html( $slide['secondary'] ); ?></a>
									</div>
								</div>
							</article>
						<?php endforeach; ?>
					</div>

					<div class="fk-carousel__arrows" aria-label="Управление слайдером">
						<button class="fk-carousel__arrow fk-carousel__arrow--prev" type="button" data-fk-switch-prev aria-label="Предыдущий слайд">
							<svg viewBox="0 0 42 18" aria-hidden="true" focusable="false">
								<path d="M11.4 1.1 3.5 9l7.9 7.9" />
								<path d="M4.2 9h34.3" />
							</svg>
						</button>
						<button class="fk-carousel__arrow fk-carousel__arrow--next" type="button" data-fk-switch-next aria-label="Следующий слайд">
							<svg viewBox="0 0 42 18" aria-hidden="true" focusable="false">
								<path d="M30.6 1.1 38.5 9l-7.9 7.9" />
								<path d="M37.8 9H3.5" />
							</svg>
						</button>
					</div>

					<div class="fk-carousel__dots" role="tablist" aria-label="Слайды карусели">
						<?php foreach ( $slides as $index => $slide ) : ?>
							<?php $slide_id = 'carousel-' . $variant['id'] . '-' . $slide['id']; ?>
							<button type="button" role="tab" aria-label="<?php echo esc_attr( 'Показать слайд: ' . $slide['kicker'] ); ?>" aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $slide_id ); ?>" data-fk-switch-target="<?php echo esc_attr( $slide_id ); ?>">
								<span></span>
							</button>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
