<?php 
if(!class_exists('element_gva_feature_block')):
   class element_gva_feature_block{
      public function render_form(){
         $fields = array(
            'type' => 'element_gva_feature_block',
            'title' => t('Features Block'),
            'fields' => array(
               array(
                  'id'        => 'title',
                  'type'      => 'text',
                  'title'     => t('Title'),
                  'admin'     => true,
                  'default'   => 'Manage IT services',
               ),
               array(
                  'id'        => "icon",
                  'type'      => 'text',
                  'title'     => t("Icon"),
                  'default'   => 'flaticon-review',
               ),
               array(
                  'id'        => "link",
                  'type'      => 'text',
                  'title'     => t("Link"),
               ),
               array(
                  'id'           => "content",
                  'type'         => 'text',
                  'title'        => t("Content"),
                  'default'      => 'There are many lipsum of in pass sages of available some.'
               ),
               array(
                  'id'        => 'style',
                  'type'      => 'select',
                  'title'     => t('Style'),
                  'options'   => array(
                     'style-1'   => 'Style 01',
                     'style-2'   => 'Style 02',
                     'style-3'   => 'Style 03',
                     'style-4'   => 'Style 04',
                     'style-5'   => 'Style 05'
                  ),
                  'class'     => 'width-1-4'
               ),
               array(
                  'id'        => 'el_class',
                  'type'      => 'text',
                  'title'     => t('Extra Class Name'),
                  'class'     => 'width-1-4'
               ),
               array(
                  'id'        => 'animate',
                  'type'      => 'select',
                  'title'     => t('Animation'),
                  'desc'      => t('Entrance animation for element'),
                  'options'   => gavias_content_builder_animate(),
                  'class'     => 'width-1-4'
               ), 
               array(
                  'id'        => 'animate_delay',
                  'type'      => 'select',
                  'title'     => t('Animation Delay'),
                  'options'   => gavias_content_builder_delay_wow(),
                  'desc'      => '0 = default',
                  'class'     => 'width-1-4'
               ),  
            ),                                     
         );
         return $fields;
      }

      public static function render_content( $attr = array(), $content = '' ){
         global $base_url;
         $default = array(
            'title'           => '',
            'style'           => 'style-1',
            'icon'            => '',
            'image'           => '',
            'content'         => '',
            'link'            => '',
            'el_class'        => '',
            'animate'         => '',
            'animate_delay'   => '',
            'col_lg'          => '4',
            'col_md'          => '3',
            'col_sm'          => '2',
            'col_xs'          => '1',
            'auto_play'       => '0',
            'pagination'      => '0',
            'navigation'      => '0'
         );

         extract(gavias_merge_atts($default, $attr));

         $classes = array();
         $classes[] = $el_class;
         $classes[] = $style;
         if($animate){
            $classes[] = 'wow'; 
            $classes[] = $animate; 
         } 
         $link = gavias_get_uri($link); 
         ob_start();
      ?>
         
      <div class="el-feature-block <?php echo implode(' ', $classes) ?>"> 
         <?php if($title && $style == 'style-1'){ ?>
            <div class="feature-one__single">
               <div class="feature-one__content">
                  <?php 
                     if($icon){
                        print '<span class="feature-one__icon"><i class="' . $icon . '"></i></span>';
                     }
                  ?>
                  <div class="feature-one__wrap">
                     <div class="feature-one__content-inner">
                        <?php 
                           if($title){
                              print '<h3 class="feature-one__title">' .  $title . '</h3>';
                           } 
                           if($content){ print '<div class="feature-one__desc">' . $content . '</div>'; }  
                        ?>
                     </div>
                     <?php 
                        if($link){ 
                           print '<div class="feature-one__action"><a class="btn-border" href="' . $link . '"><i class="fas fa-arrow-right"></i></a></div>';
                        } 
                     ?>
                  </div>
               </div>
               <?php
                  if($link){
                     print '<a class="feature-one__overlay-link" href="' . $link . '"></a>';
                  } 
               ?>
            </div>
         <?php } ?>   

         <?php if($style == 'style-2'){ ?>
            <div class="feature-two__single">
               <span class="feature-two__shape"></span>
               <div class="feature-two__content">
                  <?php 
                     if($icon){
                        print '<span class="feature-two__icon"><i class="' . $icon . '"></i></span>';
                     }
                  ?>
                  <div class="feature-two__content-inner">
                     <?php 
                        if($title){
                           print '<h3 class="feature-two__title">' .  $title . '</h3>';
                        } 
                        if($content){ print '<div class="feature-two__desc">' . $content . '</div>'; } 
                        if($link){ 
                           print '<div class="feature-two__action"><a class="btn-readmore" href="' . $link . '"><i class="fas fa-arrow-right"></i></a></div>';
                        }
                     ?>
                  </div>

               </div>
               <?php
                  if($link){ 
                     print '<a class="feature-two__overlay-link" href="' . $link . '"></a>';
                  } 
               ?>
            </div>
         <?php } ?> 

         <?php if($style == 'style-3'){ ?>
            <div class="feature-three__single">
               <?php
                  if($link){ 
                     print '<a class="feature-three__overlay-link" href="' . $link . '"></a>';
                  } 
               ?>
               <div class="feature-three__content">
                  <?php 
                     if($icon){
                        print '<span class="feature-three__icon"><i class="' . $icon . '"></i></span>';
                     }
                     if($title){
                        print '<h3 class="feature-three__title">' .  $title . '</h3>';
                     } 
                     if($content){ 
                        print '<div class="feature-three__desc">' . $content . '</div>'; 
                     } 
                  ?>
               </div>
               
            </div>
         <?php } ?>

         <?php if($style == 'style-4'){ ?>
            <div class="feature-four__single">
               <?php 
                  if($link){ 
                     print '<a class="feature-four__overlay-link" href="' . $link . '"></a>';
                  } 
               ?>
               <div class="feature-four__content">
                  <?php 
                     if($icon){
                        print '<span class="feature-four__icon"><i class="' . $icon . '"></i></span>';
                     }
                     if($title){
                        print '<h3 class="feature-four__title">' .  $title . '</h3>';
                     } 
                     if($content){ 
                        print '<div class="feature-four__desc">' . $content . '</div>'; 
                     }
                     if($link){ 
                        print '<div class="feature-four__action"><a class="btn-readmore" href="' . $link . '">' . t('Learn more') . '<i class="fas fa-arrow-right"></i></a></div>';
                     } 
                  ?>
               </div>
               
            </div>
         <?php } ?> 

         <?php if($style == 'style-5'){ ?>
            <div class="feature-five__single">
               <div class="feature-five__content">
                  <?php 
                     if($icon){
                        print '<span class="feature-five__icon"><i class="' . $icon . '"></i></span>';
                     }
                     if($title){
                        print '<h3 class="feature-five__title">' .  $title . '</h3>';
                     } 
                     if($content){ 
                        print '<div class="feature-five__desc">' . $content . '</div>'; 
                     } 
                     if($link){ 
                        print '<div class="feature-five__action"><a class="btn-readmore" href="' . $link . '"><i class="fas fa-arrow-right"></i></a></div>';
                     } 
                  ?>
               </div>
            </div>
         <?php } ?> 

      </div> 

      <?php return ob_get_clean();
      }
   }
endif;

