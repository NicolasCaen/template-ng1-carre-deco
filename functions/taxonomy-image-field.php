<?php

/**
 * Hook « reusable » pour ajouter un champ image à n’importe quelle taxonomie
 * Utilisation : add_taxonomy_image_field('category');
 */
function add_taxonomy_image_field(string $tax) {
    // Affichage
    add_action("{$tax}_add_form_fields",  '_taxonomy_image_add_field',  10, 1);
    add_action("{$tax}_edit_form_fields", '_taxonomy_image_edit_field', 10, 2);

    // Sauvegarde
    add_action("created_{$tax}", 'save_taxonomy_image_field', 10, 2);
    add_action("edited_{$tax}",  'save_taxonomy_image_field', 10, 2);

    // JS media uploader
    add_action('admin_enqueue_scripts', '_load_media_for_taxonomy_image');
}

/* ---------- Affichage : ajout ---------- */
function _taxonomy_image_add_field() {
    wp_nonce_field('taxonomy_image_nonce', '_tax_image_nonce');
    ?>
    <div class="form-field">
        <label for="taxonomy-image">Image</label>
        <input type="text" name="taxonomy_image" id="taxonomy-image" value="">
        <button type="button" class="button button-upload-tax-img">Choisir une image</button>
        <p class="description">URL de l’image pour cette taxonomie</p>
    </div>
    <?php
}

/* ---------- Affichage : édition ---------- */
function _taxonomy_image_edit_field($term) {
    wp_nonce_field('taxonomy_image_nonce', '_tax_image_nonce');
    $image = get_term_meta($term->term_id, 'taxonomy_image', true);
    ?>
    <tr class="form-field">
        <th scope="row"><label for="taxonomy-image">Image</label></th>
        <td>
            <input type="text" name="taxonomy_image" id="taxonomy-image" value="<?php echo esc_attr($image); ?>">
            <button type="button" class="button button-upload-tax-img">Choisir une image</button>
            <p class="description">URL de l’image pour cette taxonomie</p>
            <?php if ($image) : ?>
                <p><img src="<?php echo esc_url($image); ?>" style="max-width:200px;height:auto;margin-top:10px;"></p>
            <?php endif; ?>
        </td>
    </tr>
    <?php
}

/* ---------- Sauvegarde ---------- */
function save_taxonomy_image_field($term_id) {
    if (!isset($_POST['_tax_image_nonce']) || !wp_verify_nonce($_POST['_tax_image_nonce'], 'taxonomy_image_nonce')) {
        return;
    }
    if (isset($_POST['taxonomy_image'])) {
        update_term_meta($term_id, 'taxonomy_image', esc_url_raw($_POST['taxonomy_image']));
    } else {
        delete_term_meta($term_id, 'taxonomy_image');
    }
}

/* ---------- JS media uploader ---------- */
function _load_media_for_taxonomy_image($hook) {
    // charge media-editor uniquement sur add/edit taxo
    if (in_array($hook, ['term.php', 'edit-tags.php'], true)) {
        wp_enqueue_media();
        add_action('admin_footer', '_taxonomy_image_media_script');
    }
}

/* ---------- Script inline dans le footer ---------- */
function _taxonomy_image_media_script() { ?>
    <script>
    jQuery(function($){
        $('body').on('click', '.button-upload-tax-img', function(e){
            e.preventDefault();
            const button = $(this),
                  input  = button.prev('input[type="text"]'),
                  frame  = wp.media({
                      title: 'Choisir une image',
                      button: { text: 'Utiliser cette image' },
                      multiple: false
                  });
            frame.on('select', function(){
                input.val(frame.state().get('selection').first().toJSON().url);
            });
            frame.open();
        });
    });
    </script>
<?php }

/* ---------- Activer le champ pour la taxonomie « category » ---------- */
add_taxonomy_image_field('categorie');
