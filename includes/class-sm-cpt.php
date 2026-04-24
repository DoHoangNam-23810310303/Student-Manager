<?php

if (!defined('ABSPATH')) {
    exit;
}

final class SM_CPT
{
    private const POST_TYPE = 'sinh_vien';
    private const NONCE_ACTION = 'sm_save_student_meta';
    private const NONCE_NAME = 'sm_student_nonce';

    /**
     * @return array<string, string>
     */
    public static function majors(): array
    {
        return [
            'cntt' => 'CNTT',
            'kinh_te' => 'Kinh te',
            'marketing' => 'Marketing',
        ];
    }

    public static function init(): void
    {
        add_action('init', [self::class, 'register_post_type']);
        add_action('add_meta_boxes', [self::class, 'register_meta_boxes']);
        add_action('save_post', [self::class, 'save_meta_boxes']);
    }

    public static function register_post_type(): void
    {
        $labels = [
            'name' => 'Sinh vien',
            'singular_name' => 'Sinh vien',
            'menu_name' => 'Sinh vien',
            'add_new' => 'Them moi',
            'add_new_item' => 'Them sinh vien',
            'edit_item' => 'Sua sinh vien',
            'new_item' => 'Sinh vien moi',
            'view_item' => 'Xem sinh vien',
            'search_items' => 'Tim sinh vien',
            'not_found' => 'Khong tim thay sinh vien',
        ];

        register_post_type(
            self::POST_TYPE,
            [
                'labels' => $labels,
                'public' => true,
                'show_in_menu' => true,
                'menu_position' => 20,
                'has_archive' => false,
                'supports' => ['title', 'editor'],
                'show_in_rest' => true,
                'rewrite' => ['slug' => 'sinh-vien'],
            ]
        );
    }

    public static function register_meta_boxes(): void
    {
        add_meta_box(
            'sm_student_extra',
            'Thong tin sinh vien',
            [self::class, 'render_meta_box'],
            self::POST_TYPE,
            'normal',
            'default'
        );
    }

    /**
     * @param \WP_Post $post
     */
    public static function render_meta_box($post): void
    {
        wp_nonce_field(self::NONCE_ACTION, self::NONCE_NAME);

        $mssv = (string) get_post_meta($post->ID, '_sm_mssv', true);
        $major = (string) get_post_meta($post->ID, '_sm_major', true);
        $birthdate = (string) get_post_meta($post->ID, '_sm_birthdate', true);
        ?>
        <p>
            <label for="sm_mssv"><strong>Ma so sinh vien (MSSV)</strong></label><br>
            <input
                type="text"
                id="sm_mssv"
                name="sm_mssv"
                value="<?php echo esc_attr($mssv); ?>"
                class="regular-text"
            >
        </p>

        <p>
            <label for="sm_major"><strong>Lop/Chuyen nganh</strong></label><br>
            <select id="sm_major" name="sm_major">
                <option value="">-- Chon --</option>
                <?php foreach (self::majors() as $value => $label): ?>
                    <option value="<?php echo esc_attr($value); ?>" <?php selected($major, $value); ?>>
                        <?php echo esc_html($label); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="sm_birthdate"><strong>Ngay sinh</strong></label><br>
            <input
                type="date"
                id="sm_birthdate"
                name="sm_birthdate"
                value="<?php echo esc_attr($birthdate); ?>"
            >
        </p>
        <?php
    }

    public static function save_meta_boxes(int $post_id): void
    {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        $post_type = get_post_type($post_id);
        if ($post_type !== self::POST_TYPE) {
            return;
        }

        if (!isset($_POST[self::NONCE_NAME])) {
            return;
        }

        if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST[self::NONCE_NAME])), self::NONCE_ACTION)) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        $mssv = isset($_POST['sm_mssv']) ? sanitize_text_field(wp_unslash($_POST['sm_mssv'])) : '';
        $major = isset($_POST['sm_major']) ? sanitize_text_field(wp_unslash($_POST['sm_major'])) : '';
        $birthdate = isset($_POST['sm_birthdate']) ? sanitize_text_field(wp_unslash($_POST['sm_birthdate'])) : '';

        if (!array_key_exists($major, self::majors())) {
            $major = '';
        }

        if ($birthdate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthdate)) {
            $birthdate = '';
        }

        update_post_meta($post_id, '_sm_mssv', $mssv);
        update_post_meta($post_id, '_sm_major', $major);
        update_post_meta($post_id, '_sm_birthdate', $birthdate);
    }
}

