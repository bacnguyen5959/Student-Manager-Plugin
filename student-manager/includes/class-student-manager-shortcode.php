<?php
class Student_Manager_Shortcode {
    public function init() {
        add_shortcode( 'danh_sach_sinh_vien', array( $this, 'render_shortcode' ) );
    }

    public function render_shortcode( $atts ) {
        $args = array(
            'post_type'      => 'sinh_vien',
            'posts_per_page' => -1,
            'post_status'    => 'publish'
        );

        $query = new WP_Query( $args );

        ob_start();

        if ( $query->have_posts() ) {
            echo '<div class="student-manager-table-wrapper">';
            echo '<table class="student-manager-table">';
            echo '<thead>';
            echo '<tr>';
            echo '<th>STT</th>';
            echo '<th>MSSV</th>';
            echo '<th>Họ tên</th>';
            echo '<th>Chuyên Ngành</th>'; //Đổi thành lớp nếu muốn (để đồng bộ với code), mặc định là chuyên ngành cho phù hợp thực tế
            echo '<th>Ngày sinh</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';

            $stt = 1;
            while ( $query->have_posts() ) {
                $query->the_post();
                $post_id = get_the_ID();
                $mssv = get_post_meta( $post_id, '_student_mssv', true );
                $lop = get_post_meta( $post_id, '_student_lop', true );
                $ngay_sinh = get_post_meta( $post_id, '_student_ngay_sinh', true );
                
                // Format date if needed
                if (!empty($ngay_sinh)) {
                    $date_obj = date_create($ngay_sinh);
                    $ngay_sinh_formatted = $date_obj ? date_format($date_obj, 'd/m/Y') : $ngay_sinh;
                } else {
                    $ngay_sinh_formatted = '';
                }

                echo '<tr>';
                echo '<td>' . $stt . '</td>';
                echo '<td>' . esc_html( $mssv ) . '</td>';
                echo '<td>' . esc_html( get_the_title() ) . '</td>';
                echo '<td>' . esc_html( $lop ) . '</td>';
                echo '<td>' . esc_html( $ngay_sinh_formatted ) . '</td>';
                echo '</tr>';

                $stt++;
            }

            echo '</tbody>';
            echo '</table>';
            echo '</div>';
            
            wp_reset_postdata();
        } else {
            echo '<p>Không có sinh viên nào.</p>';
        }

        return ob_get_clean();
    }
}
