<?php
class Student_Manager_CPT {
    public function init() {
        add_action( 'init', array( $this, 'register_cpt' ) );
        add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
        add_action( 'save_post', array( $this, 'save_meta_boxes' ) );
    }

    public function register_cpt() {
        $labels = array(
            'name'               => 'Sinh viên',
            'singular_name'      => 'Sinh viên',
            'menu_name'          => 'Sinh viên',
            'add_new'            => 'Thêm mới',
            'add_new_item'       => 'Thêm Sinh viên mới',
            'edit_item'          => 'Sửa Sinh viên',
            'new_item'           => 'Sinh viên mới',
            'view_item'          => 'Xem Sinh viên',
            'search_items'       => 'Tìm kiếm Sinh viên',
            'not_found'          => 'Không tìm thấy Sinh viên nào',
            'not_found_in_trash' => 'Không có Sinh viên nào trong thùng rác'
        );

        $args = array(
            'labels'              => $labels,
            'public'              => true,
            'has_archive'         => true,
            'publicly_queryable'  => true,
            'query_var'           => true,
            'rewrite'             => array( 'slug' => 'sinh-vien' ),
            'capability_type'     => 'post',
            'hierarchical'        => false,
            'menu_position'       => 5,
            'menu_icon'           => 'dashicons-welcome-learn-more',
            'supports'            => array( 'title', 'editor' )
        );

        register_post_type( 'sinh_vien', $args );
    }

    public function add_meta_boxes() {
        add_meta_box(
            'student_info_meta_box',
            'Thông tin Sinh viên',
            array( $this, 'render_meta_box' ),
            'sinh_vien',
            'normal',
            'high'
        );
    }

    public function render_meta_box( $post ) {
        // Add a nonce field so we can check for it later.
        wp_nonce_field( 'student_info_nonce_action', 'student_info_nonce' );

        $mssv = get_post_meta( $post->ID, '_student_mssv', true );
        $lop = get_post_meta( $post->ID, '_student_lop', true );
        $ngay_sinh = get_post_meta( $post->ID, '_student_ngay_sinh', true );

        echo '<p>';
        echo '<label for="student_mssv"><strong>Mã số sinh viên (MSSV):</strong></label><br>';
        echo '<input type="text" id="student_mssv" name="student_mssv" value="' . esc_attr( $mssv ) . '" size="25" style="width:100%; max-width:400px; margin-top:5px;" />';
        echo '</p>';

        echo '<p>';
        echo '<label for="student_lop"><strong>Lớp/Chuyên ngành:</strong></label><br>';
        echo '<select id="student_lop" name="student_lop" style="width:100%; max-width:400px; margin-top:5px;">';
        echo '<option value="">-- Chọn chuyên ngành --</option>';
        echo '<option value="CNTT" ' . selected( $lop, 'CNTT', false ) . '>Công nghệ thông tin (CNTT)</option>';
        echo '<option value="Kinh tế" ' . selected( $lop, 'Kinh tế', false ) . '>Kinh tế</option>';
        echo '<option value="Marketing" ' . selected( $lop, 'Marketing', false ) . '>Marketing</option>';
        echo '</select>';
        echo '</p>';

        echo '<p>';
        echo '<label for="student_ngay_sinh"><strong>Ngày sinh:</strong></label><br>';
        echo '<input type="date" id="student_ngay_sinh" name="student_ngay_sinh" value="' . esc_attr( $ngay_sinh ) . '" style="width:100%; max-width:400px; margin-top:5px;" />';
        echo '</p>';
    }

    public function save_meta_boxes( $post_id ) {
        // Check if our nonce is set.
        if ( ! isset( $_POST['student_info_nonce'] ) ) {
            return;
        }

        // Verify that the nonce is valid.
        if ( ! wp_verify_nonce( $_POST['student_info_nonce'], 'student_info_nonce_action' ) ) {
            return;
        }

        // If this is an autosave, our form has not been submitted, so we don't want to do anything.
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        // Check the user's permissions.
        if ( isset( $_POST['post_type'] ) && 'sinh_vien' == $_POST['post_type'] ) {
            if ( ! current_user_can( 'edit_post', $post_id ) ) {
                return;
            }
        }

        /* OK, it's safe for us to save the data now. */

        // Make sure that it is set.
        if ( isset( $_POST['student_mssv'] ) ) {
            $my_data = sanitize_text_field( $_POST['student_mssv'] );
            update_post_meta( $post_id, '_student_mssv', $my_data );
        }

        if ( isset( $_POST['student_lop'] ) ) {
            $my_data = sanitize_text_field( $_POST['student_lop'] );
            update_post_meta( $post_id, '_student_lop', $my_data );
        }

        if ( isset( $_POST['student_ngay_sinh'] ) ) {
            $my_data = sanitize_text_field( $_POST['student_ngay_sinh'] );
            update_post_meta( $post_id, '_student_ngay_sinh', $my_data );
        }
    }
}
