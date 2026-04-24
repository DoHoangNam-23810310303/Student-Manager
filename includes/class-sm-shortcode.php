<?php

if (!defined('ABSPATH')) {
    exit;
}

final class SM_Shortcode
{
    public static function init(): void
    {
        add_shortcode('danh_sach_sinh_vien', [self::class, 'render']);
        add_action('wp_enqueue_scripts', [self::class, 'register_assets']);
    }

    public static function register_assets(): void
    {
        wp_register_style(
            'student-manager-frontend',
            SM_PLUGIN_URL . 'assets/css/student-manager.css',
            [],
            '1.0.0'
        );
    }

    public static function render(): string
    {
        wp_enqueue_style('student-manager-frontend');

        $query = new WP_Query(
            [
                'post_type' => 'sinh_vien',
                'posts_per_page' => -1,
                'orderby' => 'title',
                'order' => 'ASC',
                'post_status' => 'publish',
            ]
        );

        ob_start();
        ?>
        <div class="sm-wrapper">
            <table class="sm-table">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>MSSV</th>
                    <th>Ho ten</th>
                    <th>Lop</th>
                    <th>Ngay sinh</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($query->have_posts()): ?>
                    <?php
                    $index = 1;
                    while ($query->have_posts()):
                        $query->the_post();

                        $post_id = get_the_ID();
                        $mssv = (string) get_post_meta($post_id, '_sm_mssv', true);
                        $major_key = (string) get_post_meta($post_id, '_sm_major', true);
                        $birthdate = (string) get_post_meta($post_id, '_sm_birthdate', true);
                        $major_label = SM_CPT::majors()[$major_key] ?? '';
                        ?>
                        <tr>
                            <td><?php echo esc_html((string) $index); ?></td>
                            <td><?php echo esc_html($mssv); ?></td>
                            <td><?php echo esc_html(get_the_title()); ?></td>
                            <td><?php echo esc_html($major_label); ?></td>
                            <td><?php echo esc_html($birthdate); ?></td>
                        </tr>
                        <?php
                        $index++;
                    endwhile;
                    ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">Chua co du lieu sinh vien.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
        wp_reset_postdata();

        return (string) ob_get_clean();
    }
}

