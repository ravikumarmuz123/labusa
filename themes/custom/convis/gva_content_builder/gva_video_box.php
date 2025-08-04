<?php 
if(!class_exists('element_gva_video_box')):
   class element_gva_video_box{
      public function render_form(){
         $fields = array(
            'type' => 'gsc_video_box',
            'title' => ('Video Box'), 
            'size' => 3,
            'fields' => array(
               array(
                  'id'        => 'title',
                  'type'      => 'text',
                  'title'     => t('Title'),
                  'admin'     => true
               ),
               array(
                  'id'        => 'content',
                  'type'      => 'text',
                  'title'     => t('Data Url'),
                  'desc'      => t('example: https://www.youtube.com/watch?v=iq4WZ-Mjbwg'),
               ),
               array(
                  'id'        => 'image',
                  'type'      => 'upload',
                  'title'     => t('Image Preview'),
               ),
               array(
                  'id'        => 'desc',
                  'type'      => 'text',
                  'title'     => t('Desciption Video')
               ),
               array(
                  'id'        => 'link',
                  'type'      => 'text',
                  'title'     => t('Link for style 2')
               ),
               array(
                  'id'        => 'style',
                  'type'      => 'select',
                  'options'   => array(
                     'style-1'         => 'Style 1',
                     'style-2'         => 'Style 2'
                  )
               ),
               array(
                  'id'        => 'animate',
                  'type'      => 'select',
                  'title'     => t('Animation'),
                  'desc'      => t('Entrance animation for element'),
                  'options'   => gavias_content_builder_animate(),
                  'class'     => 'width-1-2'
               ), 
               array(
                  'id'        => 'animate_delay',
                  'type'      => 'select',
                  'title'     => t('Animation Delay'),
                  'options'   => gavias_content_builder_delay_wow(),
                  'desc'      => '0 = default',
                  'class'     => 'width-1-2'
               ), 
               array(
                  'id'        => 'el_class',
                  'type'      => 'text',
                  'title'     => t('Extra class name'),
                  'desc'      => t('Style particular content element differently - add a class name and refer to it in custom CSS.'),
               ),
            ),                                       
         );
         return $fields;
      }

      public static function render_content( $attr, $content = null ){
         global $base_url;
         extract(gavias_merge_atts(array(
            'title'           => '',
            'content'         => '',
            'image'           => '',
            'desc'            => '',
            'link'            => '',
            'style'           => 'style-1',
            'animate'         => '',
            'animate_delay'   => '',
            'el_class'        => '',
         ), $attr));

         $_id = gavias_content_builder_makeid();
         if($image){
            $image = $base_url .$image; 
         }
         if($animate) $el_class .= ' wow ' . $animate; 
         ob_start();
      ?>
      
      <?php if($style == 'style-1'){ ?>
         <div class="widget gsc-video-box video-box-one__single<?php print $el_class;?> <?php print (empty($image) ? '' : 'has-image'); ?>" <?php print gavias_content_builder_print_animate_wow('', $animate_delay) ?>>
            <?php if($image){ ?>
            <div class="video-box-one__image">
                  <img src="<?php print $image ?>" alt="<?php print $title ?>"/>
            </div> 
            <?php } ?>
            <div class="video-box-one__content <?php print (empty($image) ? '' : 'has-image'); ?>">
               <a class="video-box-one__link popup-video gsc-video-link" href="<?php print $content ?>"><span class="icon"><i class="fa fa-play"></i></span></a>
               <?php if($desc){ ?><div class="video-box-one__desc"><?php print $desc ?></div><?php } ?>
            </div> 
              
         </div>  
      <?php } ?>  

      <?php if($style == 'style-2'){ ?>
         <div class="widget gsc-video-box video-box-two__single<?php print $el_class;?> <?php print (empty($image) ? '' : 'has-image'); ?>" <?php print gavias_content_builder_print_animate_wow('', $animate_delay) ?>>
            <?php if($image){ ?>
            <div class="video-box-two__image">
                  <img src="<?php print $image ?>" alt="<?php print $title ?>"/>
            </div> 
            <?php } ?>
            <div class="video-box-two__content <?php print (empty($image) ? '' : 'has-image'); ?>">
               <a class="video-box-two__link popup-video gsc-video-link" href="<?php print $content ?>"><span class="icon"><i class="fa fa-play"></i></span></a>
               <?php if($desc){ ?><div class="video-box-two__desc"><?php print $desc ?></div><?php } ?>
            </div> 
              
         </div> 
      <?php } ?> 
      
      <?php return ob_get_clean() ?>
       <?php
      }
      
   }
endif;   




