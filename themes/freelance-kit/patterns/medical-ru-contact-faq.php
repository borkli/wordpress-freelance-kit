<?php
/**
 * Title: Medical RU contact and FAQ
 * Slug: freelance-kit/medical-ru-contact-faq
 * Categories: freelance-kit, call-to-action
 * Description: Sales-oriented contact, reasons to choose, reviews and FAQ for a Russian clinic website.
 *
 * @package FreelanceKit
 */
?>
<!-- wp:group {"align":"full","className":"fk-section fk-proof-section","style":{"spacing":{"padding":{"top":"72px","right":"24px","bottom":"72px","left":"24px"}}},"layout":{"type":"constrained","wideSize":"1180px"}} -->
<div class="wp-block-group alignfull fk-section fk-proof-section" id="reviews" style="padding-top:72px;padding-right:24px;padding-bottom:72px;padding-left:24px">
	<div class="fk-proof-grid alignwide">
		<div class="fk-proof-copy">
			<h2>Меньше тревоги, больше понятных действий</h2>
			<p>Для клиники важно не перегружать пациента: показываем цену, врача, ближайшее время, адрес, отзывы и простой способ записаться.</p>
		</div>
		<div class="fk-proof-cards">
			<div class="fk-proof-card"><span>01</span><h3>Запись без ожидания</h3><p>Телефон, форма, мессенджер и понятное подтверждение записи.</p></div>
			<div class="fk-proof-card"><span>02</span><h3>Честный маршрут</h3><p>Что взять с собой, сколько длится прием, когда будут результаты.</p></div>
			<div class="fk-proof-card"><span>03</span><h3>Доверие к врачу</h3><p>Имя, специальность, стаж, доступное время и аккуратная фотография.</p></div>
		</div>
	</div>
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"fk-section fk-contact-section","style":{"spacing":{"padding":{"top":"84px","right":"24px","bottom":"84px","left":"24px"}}},"layout":{"type":"constrained","wideSize":"1180px"}} -->
<div class="wp-block-group alignfull fk-section fk-contact-section" id="contact" style="padding-top:84px;padding-right:24px;padding-bottom:84px;padding-left:24px">
	<div class="fk-contact-layout alignwide">
		<div class="fk-contact-copy">
			<h2>Форма короткая. Все остальное уточнит администратор</h2>
			<div class="fk-faq-list">
				<details>
					<summary><span>Можно ли записаться без звонка?</span></summary>
					<p>Да, заявка на сайте предварительная. Администратор связывается с пациентом и подтверждает время.</p>
				</details>
				<details>
					<summary><span>Почему цены указаны “от”?</span></summary>
					<p>В медицине итоговая стоимость зависит от консультации, обследования и индивидуального плана лечения.</p>
				</details>
				<details>
					<summary><span>Что будет после заявки?</span></summary>
					<p>Администратор уточнит направление, предложит время и подскажет, нужна ли подготовка к приему.</p>
				</details>
			</div>
		</div>
		<form class="fk-form-card fk-lead-form fk-lead-form--compact" action="#" method="post">
			<div class="fk-form-card__head">
				<h3>Записаться на прием</h3>
			</div>
			<label><span class="fk-visually-hidden">Ваше имя</span><input type="text" name="name" autocomplete="name" placeholder="Ваше имя"></label>
			<label><span class="fk-visually-hidden">Телефон</span><input type="tel" name="phone" autocomplete="tel" inputmode="tel" data-fk-phone placeholder="+7 (___) ___-__-__"></label>
			<details class="fk-custom-select fk-form-select" data-fk-form-select data-fk-input-name="service" data-fk-value="">
				<summary><span class="fk-custom-select__label">Услуга</span><strong data-fk-select-current>Какая услуга нужна?</strong></summary>
				<div class="fk-custom-select__menu" role="listbox" aria-label="Выбор услуги">
					<button type="button" data-fk-select-value="consultation">Консультация врача</button>
					<button type="button" data-fk-select-value="diagnostics">УЗИ или анализы</button>
					<button type="button" data-fk-select-value="dentistry">Стоматология</button>
					<button type="button" data-fk-select-value="children">Детский прием</button>
				</div>
				<input type="hidden" name="service" value="">
			</details>
			<button class="fk-primary-button fk-primary-button--wide" type="button">Отправить заявку</button>
			<p class="fk-note">Нажимая кнопку, пациент соглашается на обработку персональных данных. В клиентском проекте заменить на форму плагина или CRM.</p>
		</form>
	</div>
</div>
<!-- /wp:group -->
