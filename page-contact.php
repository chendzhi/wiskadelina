<?php
/**
 * Template Name: Contacto
 */
get_header();
?>
<main>

    <section class="page-hero">
      <p class="eyebrow">Contacto</p>
      <h1>Consulta precio y disponibilidad sin compromiso</h1>
      <p>Completa el formulario y un asesor te contactara para confirmar disponibilidad, envio y detalles del producto. Este sitio no procesa pagos.</p>
    </section>

    <section class="content-section" id="consulta">
      <div class="contact-panel">
        <div>
          <h2>Dejanos tus datos</h2>
          <p>Un asesor revisara tu consulta y te respondera por telefono o email con la informacion que necesitas.</p>
        </div>
        <form class="lead-form" id="leadForm" novalidate style="box-shadow: none; border: none; padding: 0;">
          <div class="form-grid">
            <label>
              Modelo <span>*</span>
              <select name="model" required>
                <option value="">Selecciona un modelo</option>
                <option value="7-gran-visera">7" Gran Visera</option>
                <option value="10-26-hd">10.26" HD</option>
              </select>
            </label>
            <label>
              Nombre <span>*</span>
              <input name="name" type="text" autocomplete="name" minlength="2" required placeholder="Nombre completo">
            </label>
            <label>
              Telefono <span>*</span>
              <input name="whatsapp" type="tel" autocomplete="tel" required placeholder="+52 55 1234 5678">
            </label>
            <label>
              Pais <span>*</span>
              <select name="country" required>
                <option value="">Selecciona tu pais</option>
                <option>Mexico</option>
                <option>Colombia</option>
                <option>Peru</option>
                <option>Ecuador</option>
                <option>Chile</option>
                <option>Guatemala</option>
                <option>Costa Rica</option>
                <option>Panama</option>
                <option>Otro</option>
              </select>
            </label>
            <label>
              Ciudad <span>*</span>
              <input name="city" type="text" autocomplete="address-level2" required placeholder="Ciudad">
            </label>
            <label class="full">
              Direccion o zona <span>*</span>
              <input name="address" type="text" autocomplete="street-address" required placeholder="Direccion, barrio o zona">
            </label>
            <p class="optional-note full">Si conoces los datos de tu auto, puedes agregarlos para recibir una recomendacion mas precisa.</p>
            <label>
              Marca del auto
              <input name="carBrand" type="text" placeholder="Opcional">
            </label>
            <label>
              Modelo del auto
              <input name="carModel" type="text" placeholder="Opcional">
            </label>
            <label>
              Ano del auto
              <input name="carYear" type="number" min="1990" max="2026" placeholder="Opcional">
            </label>
            <label>
              Mensaje adicional
              <input name="message" type="text" placeholder="Opcional">
            </label>
          </div>
          <button class="form-submit" type="submit">Enviar consulta</button>
          <p class="form-status" role="status" aria-live="polite"></p>
        </form>
      </div>
    </section>
</main>
<?php get_footer(); ?>
