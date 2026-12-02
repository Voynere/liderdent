<?php
/**
 * Тексты врачей и виджеты ПроДокторов (редакция сайта).
 * Сопоставление по ФИО из заголовка записи specialist.
 */
function liderdent_normalize_doctor_key( string $title ): string {
    $title = mb_strtolower( trim( $title ) );
    $title = preg_replace( '/\s+/u', ' ', $title );
    return $title;
}

function liderdent_get_doctors_profiles(): array {
    return [
        'маркова кристина павловна' => [
            'specialization' => 'Стоматолог-ортодонт',
            'education' => [
                'Образование: высшее медицинское',
                'Красноярский государственный медицинский университет имени профессора Войно-Ясенецкого',
                'Повышение квалификации: «Детская стоматология»',
                '«Оказание медицинской помощи в экстренной форме. Сердечно-лёгочная реанимация»',
                '«Эндодонтические протоколы… Protaper gold»',
                '«iTop — индивидуальный тренинг стоматологической профилактики»',
                '«Ортодонт-эксперт. Как грамотно начать лечение пациента»',
                '«Ортодонт-эксперт. Всё о лечении детей. Молочный и сменный прикус (0–12 лет)»',
                '«Ортодонт-эксперт. Уровень 2. Брекеты и элайнеры»',
            ],
            'bio' => 'Кристина Павловна — стоматолог-ортодонт, которого ценят за профессионализм, внимательное отношение и индивидуальный подход к каждому пациенту. Она подробно объясняет особенности прикуса, составляет понятный план лечения и сопровождает пациента на всех его этапах.',
            'prodoctorov_id' => '1168429',
            'prodoctorov_slug' => '1168429-markova',
        ],
        'войтова полина николаевна' => [
            'specialization' => 'Стоматолог-терапевт',
            'education' => [
                'Образование: высшее медицинское',
                'Иркутский государственный медицинский университет',
            ],
            'bio' => 'Полина Николаевна — стоматолог-терапевт, отличающаяся аккуратностью, внимательностью и высоким уровнем профессионализма. Обеспечивает комфортное лечение, подробно объясняет каждый этап и придерживается честного подхода без навязывания лишних услуг.',
            'prodoctorov_id' => '1000891',
            'prodoctorov_slug' => '1000891-voytova',
        ],
        'асрян мариам араратовна' => [
            'specialization' => 'Стоматолог-терапевт',
            'education' => [
                'Образование: высшее медицинское',
                'Приволжский исследовательский медицинский университет',
            ],
            'bio' => 'Мариам Араратовна — стоматолог-терапевт, ценимая за внимательность, доброжелательность и умение работать как со взрослыми, так и с детьми. Отличается подробными консультациями, аккуратным лечением и способностью снизить страх перед стоматологическим приёмом.',
            'prodoctorov_id' => '961942',
            'prodoctorov_slug' => '961942-asryan',
            'cases_gallery' => 'safaryan',
        ],
        'умраев тимур ахмаевич' => [
            'specialization' => 'Стоматолог-хирург, имплантолог',
            'education' => [
                'Образование: высшее медицинское',
                'Красноярский государственный медицинский университет имени профессора Войно-Ясенецкого',
            ],
            'bio' => 'Тимур Ахмаевич — стоматолог-хирург и имплантолог, известный уверенностью в работе и высоким уровнем профессионализма. Проводит даже сложные хирургические вмешательства максимально бережно, сопровождая пациента на всех этапах лечения.',
            'prodoctorov_id' => '1278212',
            'prodoctorov_slug' => '1278212-umraev',
        ],
        'сафаров рамил набиевич' => [
            'specialization' => 'Стоматолог-ортопед',
            'education' => [
                'Образование: высшее медицинское',
                'Красноярский государственный медицинский университет имени профессора Войно-Ясенецкого',
            ],
            'bio' => 'Рамил Набиевич — стоматолог-ортопед, отличающийся компетентностью, честным подходом и внимательным отношением к пациентам. Подбирает оптимальные варианты лечения, подробно объясняет все этапы и обеспечивает качественное протезирование с естественным результатом.',
            'prodoctorov_id' => '1337450',
            'prodoctorov_slug' => '1337450-safarov',
            'cases_gallery' => 'safarov',
        ],
        'хмыз светлана сергеевна' => [
            'specialization' => 'Стоматолог, пародонтолог',
            'education' => [
                'Образование: высшее медицинское',
                'Красноярский государственный медицинский университет имени профессора Войно-Ясенецкого',
            ],
            'bio' => 'Светлана Сергеевна — стоматолог и пародонтолог с комплексным подходом к лечению заболеваний дёсен и зубов. Проводит подробные консультации, эффективно лечит пародонтит и пародонтоз, помогает сохранять зубы даже в сложных клинических ситуациях.',
            'prodoctorov_id' => '241115',
            'prodoctorov_slug' => '241115-hmyz',
        ],
    ];
}

function liderdent_get_doctor_profile( string $title ): ?array {
    $profiles = liderdent_get_doctors_profiles();
    $key      = liderdent_normalize_doctor_key( $title );
    return $profiles[ $key ] ?? null;
}

/**
 * Certificates keyed by specialist CPT slug. Empty slug = no section.
 *
 * @return array<string, list<array{file:string,date:string,place:string,org:string,title:string,lecturer:string}>>
 */
function liderdent_doctor_certificates_map(): array {
    $asryan_dir  = 'assets/img/certs/safaryan/';
    $hmyz_dir    = 'assets/img/certs/hmyz/';
    $markova_dir = 'assets/img/certs/markova/';
    return [
        'asryan-mariam-araratovna' => [
            [
                'file'     => $asryan_dir . 'prodoctorov-2026.jpg',
                'date'     => '1 ноября 2026',
                'place'    => 'Красноярский край',
                'org'      => 'ПроДокторов премия 2026',
                'title'    => 'I место — Выбор пациентов в рейтинге стоматологов',
                'lecturer' => '',
            ],
            [
                'file'     => $asryan_dir . 'endodontics-2016.jpg',
                'date'     => '23 октября 2016',
                'place'    => 'Нижний Новгород',
                'org'      => 'C.T. DENT',
                'title'    => 'Ревизия системы корневого канала и прогноз эндодонтически леченного зуба',
                'lecturer' => 'Мер И.Я.',
            ],
            [
                'file'     => $asryan_dir . 'restoration-2016.jpg',
                'date'     => '24 ноября 2016',
                'place'    => 'Нижний Новгород',
                'org'      => 'C.T. DENT',
                'title'    => 'Восстановление зубного ряда прямыми реставрациями соблюдая баланс окклюзионных нагрузок',
                'lecturer' => 'Бедердинов Д.Ш.',
            ],
        ],
        'hmyz-svetlana-sergeevna' => [
            [
                'file'     => $hmyz_dir . 'prodoctorov-2026.jpg',
                'date'     => '1 ноября 2026',
                'place'    => 'Красноярский край',
                'org'      => 'ПроДокторов премия 2026',
                'title'    => 'II место — Выбор пациентов в рейтинге пародонтологов',
                'lecturer' => '',
            ],
        ],
        'markova-kristina-pavlovna' => [
            [
                'file'     => $markova_dir . 'prodoctorov-2026.jpg',
                'date'     => '1 ноября 2026',
                'place'    => 'Красноярский край',
                'org'      => 'ПроДокторов премия 2026',
                'title'    => 'III место — Выбор пациентов в рейтинге детских ортодонтов',
                'lecturer' => '',
            ],
        ],
    ];
}

function liderdent_theme_file_url( string $rel ): string {
    $rel  = ltrim( $rel, '/' );
    $path = get_template_directory() . '/' . $rel;
    return file_exists( $path ) ? get_template_directory_uri() . '/' . $rel : '';
}

function liderdent_acf_image_url( $img ): string {
    if ( ! $img ) {
        return '';
    }
    if ( is_numeric( $img ) ) {
        $url = wp_get_attachment_url( (int) $img );
        return $url ? $url : '';
    }
    if ( is_array( $img ) ) {
        if ( ! empty( $img['url'] ) ) {
            return (string) $img['url'];
        }
        $id = $img['ID'] ?? $img['id'] ?? 0;
        if ( $id ) {
            $url = wp_get_attachment_url( (int) $id );
            return $url ? $url : '';
        }
    }
    if ( is_string( $img ) && filter_var( $img, FILTER_VALIDATE_URL ) ) {
        return $img;
    }
    return '';
}

/**
 * @return list<array{url:string,date:string,place:string,org:string,title:string,lecturer:string}>
 */
function liderdent_get_doctor_certificates( $post = null ): array {
    $post = get_post( $post );
    if ( ! $post || $post->post_type !== 'specialist' ) {
        return [];
    }

    $map   = liderdent_doctor_certificates_map();
    $items = $map[ $post->post_name ] ?? [];
    $out   = [];

    foreach ( $items as $item ) {
        $url = liderdent_theme_file_url( (string) ( $item['file'] ?? '' ) );
        if ( $url === '' ) {
            continue;
        }
        $out[] = [
            'url'      => $url,
            'date'     => (string) ( $item['date'] ?? '' ),
            'place'    => (string) ( $item['place'] ?? '' ),
            'org'      => (string) ( $item['org'] ?? '' ),
            'title'    => (string) ( $item['title'] ?? '' ),
            'lecturer' => (string) ( $item['lecturer'] ?? '' ),
        ];
    }

    if ( $out ) {
        return $out;
    }

    if ( ! function_exists( 'get_field' ) ) {
        return [];
    }

    $raw = get_field( 'certificates', $post );
    $urls = [];
    if ( is_array( $raw ) ) {
        foreach ( $raw as $item ) {
            $url = liderdent_acf_image_url( $item );
            if ( $url ) {
                $urls[] = $url;
            }
        }
    } elseif ( is_string( $raw ) ) {
        $url = liderdent_acf_image_url( $raw );
        if ( $url ) {
            $urls[] = $url;
        }
    }

    if ( ! $urls ) {
        for ( $i = 1; $i <= 8; $i++ ) {
            $url = liderdent_acf_image_url( get_field( 'certificates_' . $i, $post ) );
            if ( $url ) {
                $urls[] = $url;
            }
        }
    }

    foreach ( $urls as $url ) {
        $out[] = [
            'url'      => $url,
            'date'     => '',
            'place'    => '',
            'org'      => '',
            'title'    => 'Сертификат',
            'lecturer' => '',
        ];
    }

    return $out;
}

function liderdent_render_doctor_certificates( $post = null ): void {
    $certs = liderdent_get_doctor_certificates( $post );
    if ( ! $certs ) {
        return;
    }
    $doctor = get_the_title( $post );
    ?>
    <section class="specialist-certs" aria-labelledby="specialist-certs-title">
        <h2 id="specialist-certs-title" class="page-title specialist-certs__title">Сертификаты</h2>
        <div class="specialist-certs__grid">
            <?php foreach ( $certs as $cert ) :
                $caption_parts = array_filter( [
                    $cert['title'],
                    $cert['date'] ? $cert['date'] . ( $cert['place'] ? ', ' . $cert['place'] : '' ) : '',
                    $cert['lecturer'] ? 'Лектор: ' . $cert['lecturer'] : '',
                ] );
                $caption = implode( '. ', $caption_parts );
                $alt     = $cert['title'] !== ''
                    ? ( $doctor . ' — ' . $cert['title'] )
                    : ( 'Сертификат — ' . $doctor );
                ?>
                <a class="specialist-certs__card"
                   href="<?php echo esc_url( $cert['url'] ); ?>"
                   data-fancybox="doctor-certs"
                   data-caption="<?php echo esc_attr( $caption ); ?>">
                    <span class="specialist-certs__preview">
                        <img src="<?php echo esc_url( $cert['url'] ); ?>"
                             alt="<?php echo esc_attr( $alt ); ?>"
                             width="693"
                             height="1024"
                             loading="lazy"
                             decoding="async">
                    </span>
                    <span class="specialist-certs__body">
                        <?php if ( $cert['date'] ) : ?>
                            <time class="specialist-certs__date"><?php echo esc_html( $cert['date'] ); ?></time>
                        <?php endif; ?>
                        <span class="specialist-certs__topic"><?php echo esc_html( $cert['title'] ); ?></span>
                        <?php if ( $cert['org'] || $cert['place'] ) : ?>
                            <span class="specialist-certs__org"><?php echo esc_html( trim( $cert['org'] . ( $cert['place'] ? ' · ' . $cert['place'] : '' ) ) ); ?></span>
                        <?php endif; ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
}

function liderdent_render_prodoctorov_widget( array $profile, string $doctor_title ): void {
    if ( empty( $profile['prodoctorov_id'] ) ) {
        return;
    }
    $id   = esc_attr( $profile['prodoctorov_id'] );
    $slug = esc_attr( $profile['prodoctorov_slug'] );
    $fio  = esc_html( $doctor_title );
    ?>
    <div class="single-specialist__prodoctorov">
        <h4 class="single-specialist__info-text bold">Отзывы на ПроДокторов</h4>
        <div id="pd_widget_footerd<?php echo $id; ?>"
             data-filters="lpu=111493"
             class="pd_widget_footer"
             data-doctor="<?php echo $id; ?>">
            <div class="pd_left">
                <a target="_blank" rel="noopener" class="pd_doctor_name"
                   href="https://prodoctorov.ru/krasnoyarsk/vrach/<?php echo $slug; ?>/">
                    <span class="doctor_fio"><?php echo $fio; ?></span>
                </a>
            </div>
            <div class="pd_middle">
                <div id="pd_widget_footer_content_middled<?php echo $id; ?>"></div>
            </div>
            <div class="pd_right">
                <div id="pd_widget_footer_content_rightd<?php echo $id; ?>"></div>
            </div>
        </div>
        <div class="pd_powered_by">
            <a target="_blank" rel="noopener" href="https://prodoctorov.ru/">
                <img class="pd_logo" width="132" height="24" alt="ПроДокторов"
                     src="https://prodoctorov.ru/static/_v1/pd/logos/logo-pd-widget.png">
            </a>
        </div>
    </div>
    <script>
    (function () {
        var root = document.getElementById('pd_widget_footerd<?php echo $id; ?>');
        if (!root) return;
        var name = <?php echo wp_json_encode( $doctor_title ); ?>;
        var apply = function () {
            root.querySelectorAll('.pd_widget_title, .doctor_fio').forEach(function (el) {
                if (el.textContent.trim() !== name) {
                    el.textContent = name;
                }
            });
        };
        apply();
        new MutationObserver(apply).observe(root, { childList: true, subtree: true, characterData: true });
    })();
    </script>
    <?php
}

function liderdent_get_clinic_gallery_items(): array {
    $dir = get_template_directory() . '/assets/img/clinic-gallery';
    if ( ! is_dir( $dir ) ) {
        return [];
    }
    $items = [];
    foreach ( scandir( $dir ) as $file ) {
        if ( $file === '.' || $file === '..' ) {
            continue;
        }
        $path = $dir . '/' . $file;
        if ( ! is_file( $path ) ) {
            continue;
        }
        $ext = strtolower( pathinfo( $file, PATHINFO_EXTENSION ) );
        if ( str_contains( $file, '-poster.' ) ) {
            continue;
        }
        if ( in_array( $ext, [ 'mp4', 'webm' ], true ) ) {
            $type = 'video';
        } elseif ( in_array( $ext, [ 'webp', 'jpg', 'jpeg', 'png' ], true ) ) {
            $type = 'image';
        } else {
            continue;
        }
        $base = pathinfo( $file, PATHINFO_FILENAME );
        $item = [
            'url'  => get_template_directory_uri() . '/assets/img/clinic-gallery/' . rawurlencode( $file ),
            'type' => $type,
            'file' => $file,
        ];
        if ( $type === 'video' ) {
            $poster = $dir . '/' . $base . '-poster.jpg';
            if ( is_file( $poster ) ) {
                $item['poster'] = get_template_directory_uri() . '/assets/img/clinic-gallery/' . rawurlencode( $base . '-poster.jpg' );
            }
        }
        $items[] = $item;
    }
    usort( $items, static fn( $a, $b ) => strcmp( $a['file'], $b['file'] ) );
    return $items;
}

function liderdent_get_doctor_cases_catalog(): array {
    $uri = get_template_directory_uri() . '/assets/img/';

    return [
        'safarov' => [
            [
                'title'  => 'Временная коронка с пластикой десны',
                'before' => $uri . 'safarov-cases/case-01.jpg',
                'after'  => $uri . 'safarov-cases/case-02.jpg',
            ],
            [
                'title'  => 'Имплантация и восстановление зубного ряда',
                'before' => $uri . 'safarov-cases/case-03.jpg',
                'after'  => $uri . 'safarov-cases/case-04.jpg',
            ],
            [
                'title'  => 'Протезирование на имплантах',
                'before' => $uri . 'safarov-cases/case-06.jpg',
                'after'  => $uri . 'safarov-cases/case-05.jpg',
            ],
        ],
        'safaryan' => [
            [
                'title'  => 'Эстетическая реставрация жевательных зубов',
                'before' => $uri . 'safaryan-cases/case-01-before.jpg',
                'after'  => $uri . 'safaryan-cases/case-01-after.jpg',
            ],
            [
                'title'  => 'Анатомическая реставрация композитом',
                'before' => $uri . 'safaryan-cases/case-02-before.jpg',
                'after'  => $uri . 'safaryan-cases/case-02-after.jpg',
            ],
        ],
    ];
}

function liderdent_get_doctor_cases( string $title ): array {
    $profile = liderdent_get_doctor_profile( $title );
    if ( empty( $profile['cases_gallery'] ) ) {
        return [];
    }

    $key      = is_string( $profile['cases_gallery'] ) ? $profile['cases_gallery'] : '';
    $catalog  = liderdent_get_doctor_cases_catalog();

    return $catalog[ $key ] ?? [];
}

function liderdent_render_doctor_case_card( array $case, int $index, string $fancybox_prefix ): void {
    $title  = $case['title'];
    $before = $case['before'];
    $after  = $case['after'];
    $group  = $fancybox_prefix . '-' . $index;
    ?>
    <article class="before-after__item specialist-cases__card">
        <div class="ba-compare" data-ba-compare style="--ba-pos: 52%;">
            <img class="ba-compare__img ba-compare__img--after"
                 src="<?php echo esc_url( $after ); ?>"
                 alt="<?php echo esc_attr( 'После — ' . $title ); ?>"
                 loading="lazy"
                 draggable="false">
            <div class="ba-compare__before">
                <img class="ba-compare__img ba-compare__img--before"
                     src="<?php echo esc_url( $before ); ?>"
                     alt="<?php echo esc_attr( 'До — ' . $title ); ?>"
                     loading="lazy"
                     draggable="false">
            </div>
            <div class="ba-compare__handle" aria-hidden="true">
                <span class="ba-compare__knob">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                        <path d="M6 4L2 9l4 5M12 4l4 5-4 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
            <span class="ba-compare__label ba-compare__label--before">До</span>
            <span class="ba-compare__label ba-compare__label--after">После</span>
            <input class="ba-compare__range"
                   type="range"
                   min="0"
                   max="100"
                   value="52"
                   aria-label="Сравнение до и после: <?php echo esc_attr( $title ); ?>">
            <a class="ba-compare__zoom"
               href="<?php echo esc_url( $after ); ?>"
               data-fancybox="<?php echo esc_attr( $group ); ?>"
               data-caption="После — <?php echo esc_attr( $title ); ?>"
               aria-label="Открыть фото после">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M16 16l4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
            </a>
            <a class="ba-compare__fancy-before"
               href="<?php echo esc_url( $before ); ?>"
               data-fancybox="<?php echo esc_attr( $group ); ?>"
               data-caption="До — <?php echo esc_attr( $title ); ?>"
               tabindex="-1"
               aria-hidden="true"></a>
        </div>
        <p class="before-after__item-text specialist-cases__caption"><?php echo esc_html( $title ); ?></p>
    </article>
    <?php
}

function liderdent_render_doctor_cases( string $title ): void {
    $cases = liderdent_get_doctor_cases( $title );
    if ( empty( $cases ) ) {
        return;
    }
    $count = count( $cases );
    ?>
    <section class="before-after specialist-cases" data-cases-count="<?php echo (int) $count; ?>">
        <h2 class="page-title before-after__title">РАБОТЫ ДО / ПОСЛЕ</h2>
        <p class="specialist-cases__hint">Потяните ползунок, чтобы сравнить результат</p>

        <div class="before-after__content specialist-cases__grid">
            <?php foreach ( $cases as $index => $case ) :
                liderdent_render_doctor_case_card( $case, (int) $index, 'doctor-cases' );
            endforeach; ?>
        </div>

        <div class="before-after__slider specialist-cases__slider">
            <div class="swiper specialistCasesSlider">
                <div class="swiper-wrapper">
                    <?php foreach ( $cases as $index => $case ) : ?>
                        <div class="swiper-slide">
                            <?php liderdent_render_doctor_case_card( $case, (int) $index, 'doctor-cases-mobile' ); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="before-after__slider-arrows specialist-cases__arrows">
                <button class="before-after__slider-arrow prev specialist-cases__arrow prev" type="button" aria-label="Предыдущий кейс">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/icons/arrow_left_slider_gold.svg' ); ?>" alt="">
                </button>
                <button class="before-after__slider-arrow next specialist-cases__arrow next" type="button" aria-label="Следующий кейс">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/icons/arrow_right_slider_gold.svg' ); ?>" alt="">
                </button>
            </div>
        </div>
    </section>
    <?php
}

function liderdent_get_safarov_case_images(): array {
    $dir = get_template_directory() . '/assets/img/safarov-cases';
    if ( ! is_dir( $dir ) ) {
        return [];
    }
    $images = [];
    foreach ( scandir( $dir ) as $file ) {
        if ( ! preg_match( '/\.(jpe?g|png|webp)$/i', $file ) ) {
            continue;
        }
        $images[] = get_template_directory_uri() . '/assets/img/safarov-cases/' . rawurlencode( $file );
    }
    sort( $images );
    return $images;
}
