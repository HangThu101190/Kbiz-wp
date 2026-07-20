<?php
/*
 * Template Name: Contact
 */

// ── Handle form submission ────────────────────────────────────────────────────
$form_success = false;
$form_error   = false;
$recaptcha_site_key    = '6Ld5EDYtAAAAADkmYB_HtwOeeqow3ugmTqASCVwl';
$recaptcha_site_secret = '6Ld5EDYtAAAAANigbEX7BxYxBeSAOJsL0YfFCP-D';


if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset( $_POST['kbiz_contact_nonce'] ) &&
    wp_verify_nonce( $_POST['kbiz_contact_nonce'], 'kbiz_contact_submit' )
) {
      // reCAPTCHA v3 check
    $rc_token = sanitize_text_field( $_POST['g-recaptcha-response'] ?? '' );
    if ( $rc_token ) {
        $rc_verify = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', [
            'body' => [
                'secret'   => $recaptcha_site_secret,
                'response' => $rc_token,
                'remoteip' => sanitize_text_field( $_SERVER['REMOTE_ADDR'] ),
            ],
        ]);
        $rc_data = json_decode( wp_remote_retrieve_body( $rc_verify ), true );
        if ( empty( $rc_data['success'] ) || $rc_data['score'] < 0.5 ) {
            $form_error = true;
        }
    } else {
        $form_error = true;
    }
    if ( $form_error ) { goto end_form; }

    $first_name = sanitize_text_field( $_POST['firstName'] ?? '' );
    $last_name  = sanitize_text_field( $_POST['lastName']  ?? '' );
    $email      = sanitize_email( $_POST['email']          ?? '' );
    $phone      = sanitize_text_field( $_POST['phone']     ?? '' );
    $message    = sanitize_textarea_field( $_POST['message'] ?? '' );

    if ( $first_name && $last_name && is_email( $email ) ) {
        // Save as kbiz_message CPT
        $post_id = wp_insert_post( array(
            'post_type'   => 'kbiz_message',
            'post_title'  => $first_name . ' ' . $last_name,
            'post_status' => 'publish',
            'post_date'   => current_time( 'mysql' ),
        ) );

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            update_post_meta( $post_id, 'msg_email',   $email );
            update_post_meta( $post_id, 'msg_phone',   $phone );
            update_post_meta( $post_id, 'msg_message', $message );
            // msg_read intentionally NOT set → "NOT EXISTS" = unread

            // Email notification to admin
            $to      = get_option( 'admin_email' );
            $subject = '[K-Biz] New message from ' . $first_name . ' ' . $last_name;
            $body    = "Name:    {$first_name} {$last_name}\nEmail:   {$email}\nPhone:   {$phone}\n\nMessage:\n{$message}\n\n---\nView in dashboard: " . admin_url( 'post.php?post=' . $post_id . '&action=edit' );
            wp_mail( $to, $subject, $body, array(
                'Content-Type: text/plain; charset=UTF-8',
                'Reply-To: ' . $email,
            ) );

            $form_success = true;
        } else {
            $form_error = true;
        }
    } else {
        $form_error = true;
    }
    end_form:;
}
get_header();
$vid = content_url( 'uploads/kbiz-videos' );
?>

<main class="w-full bg-white flex flex-col font-sans">

  <!-- ── Title + contact info ──────────────────────────────────────────────── -->
  <section class="w-full py-16 md:py-20 px-6 md:px-10">
    <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-2 lg:gap-16">

      <h1 data-animate class="text-5xl font-bold text-[#005E2C] md:text-[72px] md:leading-none">Contact</h1>

      <div data-animate data-animate-delay="1" class="bg-[#E8FFF3] px-8 py-10 md:px-10 md:py-12">
        <div class="mb-4 flex items-center gap-2">
          <svg width="10" height="10" viewBox="0 0 24 24" fill="#005E2C"><path d="M8 5v14l11-7z"/></svg>
          <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#005E2C]">How can we help?</span>
        </div>
        <div class="mt-6 space-y-4 text-lg leading-[1.6] text-[#005E2C] font-bold">
          <p>16A Le Quy Don Street, Nha Trang Ward, Khanh Hoa Province.</p>
          <p>(0258) 3516 343</p>
          <div class="space-y-1">
            <p><a href="mailto:kbizconsulting16@gmail.com" class="underline hover:text-[#B800FF] transition-colors">kbizconsulting16@gmail.com</a></p>
            <p><a href="mailto:info@kbiz.com.vn"           class="underline hover:text-[#B800FF] transition-colors">info@kbiz.com.vn</a></p>
          </div>
        </div>
      </div>

    </div>
  </section>

  <div class="px-6 md:px-10"><hr class="border-[#005E2C]/15" /></div>

  <!-- ── Video + Form ──────────────────────────────────────────────────────── -->
  <section class="w-full py-16 md:py-20 px-6 md:px-10">
    <div class="grid grid-cols-1 gap-12 lg:grid-cols-2 lg:gap-16 items-stretch">

      <!-- Left: video -->
      <div data-animate class="relative w-full h-[360px] lg:h-full overflow-hidden rounded-sm bg-black shadow-lg">
        <video src="<?php echo $vid; ?>/contact.mp4" autoplay loop muted playsinline
          class="h-full w-full absolute inset-0 object-cover opacity-90"></video>
      </div>

      <!-- Right: form -->
      <div data-animate data-animate-delay="1" class="flex flex-col w-full">
        <div class="mb-4 flex items-center gap-2">
          <svg width="10" height="10" viewBox="0 0 24 24" fill="#005E2C"><path d="M8 5v14l11-7z"/></svg>
          <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#005E2C]">Contact us</span>
        </div>
        <h2 class="mb-6 text-4xl font-bold text-[#005E2C] md:text-[56px] md:leading-[1.1] leading-tight">
          Tell us about your next project
        </h2>
        <hr class="border-[#B7FCD7] mb-8" />

        <form id="contact-form" method="post" action=""
              class="space-y-6 bg-[#E8FFF3] p-8 md:p-10 shadow-sm border border-[#B7FCD7]/30">

          <?php wp_nonce_field( 'kbiz_contact_submit', 'kbiz_contact_nonce' ); ?>

          <!-- Name row -->
          <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <label class="flex flex-col gap-2">
              <span class="text-xs font-mono font-bold uppercase tracking-wider text-[#005E2C]">First name *</span>
              <input type="text" name="firstName" required
                class="border border-transparent bg-[#B7FCD7] px-4 py-3 text-sm text-[#005E2C] placeholder-[#005E2C]/50 outline-none focus:bg-[#B7FCD7]/90 rounded-none transition-all" />
            </label>
            <label class="flex flex-col gap-2">
              <span class="text-xs font-mono font-bold uppercase tracking-wider text-[#005E2C]">Last name *</span>
              <input type="text" name="lastName" required
                class="border border-transparent bg-[#B7FCD7] px-4 py-3 text-sm text-[#005E2C] placeholder-[#005E2C]/50 outline-none focus:bg-[#B7FCD7]/90 rounded-none transition-all" />
            </label>
          </div>

          <!-- Email -->
          <label class="flex flex-col gap-2">
            <span class="text-xs font-mono font-bold uppercase tracking-wider text-[#005E2C]">Email *</span>
            <input type="email" name="email" required
              class="border border-transparent bg-[#B7FCD7] px-4 py-3 text-sm text-[#005E2C] placeholder-[#005E2C]/50 outline-none focus:bg-[#B7FCD7]/90 rounded-none transition-all" />
          </label>

          <!-- Phone with country selector -->
          <label class="flex flex-col gap-2 relative">
            <span class="text-xs font-mono font-bold uppercase tracking-wider text-[#005E2C]">Phone</span>
            <div class="flex border border-transparent bg-[#B7FCD7] rounded-none relative">
              <button type="button" id="country-select-btn"
                class="flex items-center gap-1.5 border-r border-[#005E2C]/15 px-3 text-sm text-[#005E2C] font-mono select-none outline-none focus:outline-none cursor-pointer">
                <span id="selected-flag" class="text-base select-none">🇻🇳</span>
                <span id="selected-code">+84</span>
                <svg id="country-chevron" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="transition-transform duration-200">
                  <path d="M6 9l6 6 6-6"/>
                </svg>
              </button>
              <input type="tel" name="phone"
                class="flex-1 bg-transparent px-4 py-3 text-sm text-[#005E2C] outline-none" />
              <!-- Country dropdown -->
              <div id="country-dropdown"
                class="hidden absolute left-0 bottom-full mb-1 z-50 w-[280px] bg-[#B7FCD7] border border-[#005E2C]/20 shadow-xl flex flex-col">
                <div class="flex items-center gap-2 px-3 py-2 border-b border-[#005E2C]/20">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-[#005E2C]/70"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                  <input type="text" id="country-search" placeholder="Search"
                    class="w-full bg-transparent text-sm text-[#005E2C] outline-none placeholder-[#005E2C]/50" />
                </div>
                <div id="country-list" class="max-h-[220px] overflow-y-auto divide-y divide-[#005E2C]/5"></div>
              </div>
            </div>
          </label>

          <!-- Message -->
          <label class="flex flex-col gap-2">
            <span class="text-xs font-mono font-bold uppercase tracking-wider text-[#005E2C]">Message</span>
            <textarea name="message" rows="5" placeholder="This is a message"
              class="resize-y border border-transparent bg-[#B7FCD7] px-4 py-3 text-sm text-[#005E2C] placeholder-[#005E2C]/50 outline-none focus:bg-[#B7FCD7]/90 rounded-none transition-all"></textarea>
          </label>

          <!-- Success alert -->
          <?php if ( $form_success ) : ?>
          <div class="bg-[#B7FCD7] border border-[#005E2C]/20 text-[#005E2C] text-xs font-semibold p-4">
            Your message has been sent successfully. We will get back to you soon!
          </div>
          <?php endif; ?>

          <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response" />

          <?php if ( ! $form_success ) : ?>
          <p class="text-[11px] text-[#005E2C]/40 text-center">
            🔒 Protected by reCAPTCHA &nbsp;·&nbsp;
            <a href="https://policies.google.com/privacy" target="_blank" rel="noopener" class="underline hover:text-[#005E2C]/70">Privacy</a>
            &nbsp;·&nbsp;
            <a href="https://policies.google.com/terms" target="_blank" rel="noopener" class="underline hover:text-[#005E2C]/70">Terms</a>
          </p>
          <?php endif; ?>

          <button type="submit"
            class="w-full bg-[#E7AAFF] py-4 text-sm font-bold uppercase tracking-widest text-[#3D0055] transition-colors hover:bg-[#d182ff] cursor-pointer">
            Submit
          </button>

        </form>
      </div>

    </div>
  </section>

</main>

<?php get_footer(); ?>

<style>.grecaptcha-badge { visibility: hidden !important; }</style>
<script src="https://www.google.com/recaptcha/api.js?render=6Ld5EDYtAAAAADkmYB_HtwOeeqow3ugmTqASCVwl"></script>
<script>
(function () {
  var form = document.getElementById('contact-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var f = this;
      grecaptcha.ready(function () {
        grecaptcha.execute('6Ld5EDYtAAAAADkmYB_HtwOeeqow3ugmTqASCVwl', { action: 'contact' }).then(function (token) {
          document.getElementById('g-recaptcha-response').value = token;
          f.submit();
        });
      });
    });
  }
})();
</script>

<script>
(function () {
  var countries = [
    { name: 'Vietnam',            code: '+84', flag: '🇻🇳' },
    { name: 'Afghanistan',        code: '+93', flag: '🇦🇫' },
    { name: 'Albania',            code: '+355', flag: '🇦🇱' },
    { name: 'Algeria',            code: '+213', flag: '🇩🇿' },
    { name: 'Argentina',          code: '+54',  flag: '🇦🇷' },
    { name: 'Australia',          code: '+61',  flag: '🇦🇺' },
    { name: 'Austria',            code: '+43',  flag: '🇦🇹' },
    { name: 'Bangladesh',         code: '+880', flag: '🇧🇩' },
    { name: 'Belgium',            code: '+32',  flag: '🇧🇪' },
    { name: 'Brazil',             code: '+55',  flag: '🇧🇷' },
    { name: 'Canada',             code: '+1',   flag: '🇨🇦' },
    { name: 'China',              code: '+86',  flag: '🇨🇳' },
    { name: 'France',             code: '+33',  flag: '🇫🇷' },
    { name: 'Germany',            code: '+49',  flag: '🇩🇪' },
    { name: 'India',              code: '+91',  flag: '🇮🇳' },
    { name: 'Indonesia',          code: '+62',  flag: '🇮🇩' },
    { name: 'Japan',              code: '+81',  flag: '🇯🇵' },
    { name: 'Korea, Republic of', code: '+82',  flag: '🇰🇷' },
    { name: 'Malaysia',           code: '+60',  flag: '🇲🇾' },
    { name: 'Singapore',          code: '+65',  flag: '🇸🇬' },
    { name: 'Thailand',           code: '+66',  flag: '🇹🇭' },
    { name: 'United Kingdom',     code: '+44',  flag: '🇬🇧' },
    { name: 'United States',      code: '+1',   flag: '🇺🇸' },
  ];

  var btn      = document.getElementById('country-select-btn');
  var chevron  = document.getElementById('country-chevron');
  var dropdown = document.getElementById('country-dropdown');
  var search   = document.getElementById('country-search');
  var list     = document.getElementById('country-list');
  var flagEl   = document.getElementById('selected-flag');
  var codeEl   = document.getElementById('selected-code');

  function render(filter) {
    filter = (filter || '').toLowerCase();
    list.innerHTML = '';
    countries.filter(function (c) {
      return c.name.toLowerCase().includes(filter) || c.code.includes(filter);
    }).forEach(function (c) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'w-full flex items-center gap-2.5 px-3 py-2 text-sm text-left hover:bg-[#005E2C]/10 transition-colors text-[#005E2C] font-sans';
      b.innerHTML = '<span class="text-base shrink-0 select-none">' + c.flag + '</span><span class="truncate">' + c.name + ' ' + c.code + '</span>';
      b.addEventListener('click', function () {
        flagEl.textContent = c.flag;
        codeEl.textContent = c.code;
        close();
      });
      list.appendChild(b);
    });
  }

  function open()  { dropdown.classList.remove('hidden'); chevron.classList.add('rotate-180'); search.focus(); search.value = ''; render(''); }
  function close() { dropdown.classList.add('hidden');    chevron.classList.remove('rotate-180'); }

  btn.addEventListener('click', function (e) {
    e.stopPropagation();
    dropdown.classList.contains('hidden') ? open() : close();
  });
  dropdown.addEventListener('click', function (e) { e.stopPropagation(); });
  search.addEventListener('input', function (e) { render(e.target.value); });
  document.addEventListener('click', close);

  render('');
})();
</script>
