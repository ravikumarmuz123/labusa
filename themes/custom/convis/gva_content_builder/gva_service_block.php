<?php 
if(!class_exists('element_gva_service_block')):
   class element_gva_service_block{
      public function render_form(){
         $fields = array(
            'type' => 'element_gva_service_block',
            'title' => t('Services Block'),
            'fields' => array(
               array(
                  'id'        => 'title',
                  'type'      => 'text',
                  'title'     => t('Title'),
                  'admin'     => true,
                  'default'   => 'Manage IT services',
                  'class'     => 'width-1-2'
               ),
               array(
                  'id'        => "image",
                  'type'      => 'upload',
                  'title'     => t("Image"),
                  'class'     => 'width-1-2',
               ),
               array(
                  'id'        => "icon",
                  'type'      => 'text',
                  'title'     => t("Icon"),
                  'default'   => 'flaticon-review',
                  'class'     => 'width-1-2'
               ),
               array(
                  'id'        => "link",
                  'type'      => 'text',
                  'title'     => t("Link"),
                  'class'     => 'width-1-2'
               ),
               array(
                  'id'           => "desc",
                  'type'         => 'text',
                  'title'        => t("Content"),
                  'default'      => ''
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
                     'style-5'   => 'Style 05',
                     'style-6'   => 'Style 06'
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
            'desc'            => '',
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
         
      <div class="el-service-block <?php echo implode(' ', $classes) ?>"> 
         <?php if($style == 'style-1'){ ?>
            <div class="service-one__single">
               <div class="service-one__content">
                  <div class="service-one__content-inner">
                     <?php
                        if($icon){
                           print '<span class="service-one__icon"><i class="' . $icon . '"></i></span>';
                        } 
                        if($title){
                           print '<h3 class="service-one__title">' .  $title . '</h3>';
                        } 
                        if($desc){ print '<div class="service-one__desc">' . $desc . '</div>'; }  
                     ?>
                  </div>
                  <div class="service-one__wrap">
                     <?php if($image){?>
                       <div class="service-one__img"><img src="<?php print ($base_url . $image) ?>" alt="<?php print $title ?>"/></div>
                     <?php } ?>
                     <?php if($link){ ?>
                        <div class="service-one__action">
                           <a class="btn-readmore" href="<?php print $link ?>">
                              <i class="fas fa-arrow-right"></i>
                           </a>
                        </div>
                     <?php } ?>
                  </div>
               </div>
               <?php
                  if($link){ 
                     print '<a class="service-one__link" href="' . $link . '"></a>';
                  } 
               ?>
            </div>
         <?php } ?> 
         <?php if($style == 'style-2'){ ?>
            <div class="service-two__single">
               <?php 
                  if($image){
                     print '<div class="service-two__image">';
                        if($link) print '<a href="' . $link . '">';
                           print '<img src="' . $base_url . $image . '" alt="' . $title . '"/>';
                        if($link) print '</a>';
                     print '</div>';
                   } 
                ?>
               <div class="service-two__wrap">
                  <?php if($link){ ?>
                     <div class="service-two__action">
                        <a class="btn-readmore" href="<?php print $link ?>">
                           <i class="fas fa-arrow-right"></i>
                        </a>
                     </div>
                  <?php } ?>
                  <div class="service-two__content">
                     <?php
                        if($icon){
                           print '<span class="service-two__icon"><i class="' . $icon . '"></i></span>';
                        } 
                     ?>
                     <div class="service-two__content-inner">
                        <?php 
                           if($title){
                              if($link) print '<a href="' . $link . '">';
                                 print '<h3 class="service-two__title">' .  $title . '</h3>';
                              if($link) print '</a>';
                           } 
                           if($desc){ print '<div class="service-two__desc">' . $desc . '</div>'; }  
                        ?>
                     </div>   
                  </div>
               </div>
            </div>
         <?php } ?>  
         <?php if($style == 'style-3'){ ?>
            <div class="service-three__single">
               <?php if($image){?>
                 <div class="service-three__image"><img src="<?php print ($base_url . $image) ?>" alt="<?php print $title ?>"/></div>
               <?php } ?>
               <div class="service-three__content">
                     <?php
                        if($icon){
                           print '<span class="service-three__icon"><i class="' . $icon . '"></i></span>';
                        } 
                        if($title){
                           print '<h3 class="service-three__title">' .  $title . '</h3>';
                        } 
                        if($desc){ print '<div class="service-three__desc">' . $desc . '</div>'; }  
                        if($link){ 
                           print '<div class="service-three__action"><a class="btn-readmore" href="' . $link . '">' . t('Learn More') . '<i class="fas fa-arrow-right"></i></a></div>';
                        }
                     ?>
               </div>
               <?php
                  if($link){ 
                     print '<a class="service-three__link" href="' . $link . '"></a>';
                  } 
               ?>
            </div>
         <?php } ?>
         <?php if($style == 'style-4'){ ?>
            <div class="service-four__single">
               <?php if($image){?>
                 <div class="service-four__image"><img src="<?php print ($base_url . $image) ?>" alt="<?php print $title ?>"/></div>
               <?php } ?>
               <div class="service-four__content">
                  <div class="service-four__content-inner">
                     <?php
                        if($icon){
                           print '<span class="service-four__icon"><i class="' . $icon . '"></i></span>';
                        } 
                        if($title){
                           print '<h3 class="service-four__title">' .  $title . '</h3>';
                        } 
                        if($desc){ print '<div class="service-four__desc">' . $desc . '</div>'; }  
                     ?>
                     <span class="service-four__shape"></span>
                  </div>
               </div>
               <?php
                  if($link){ 
                     print '<a class="service-four__link" href="' . $link . '"></a>';
                  } 
               ?>
            </div>
         <?php } ?> 
         <?php if($style == 'style-5'){ ?>
            <div class="service-five__single">
               <?php if($image){?>
                 <div class="service-five__image"><img src="<?php print ($base_url . $image) ?>" alt="<?php print $title ?>"/></div>
               <?php } ?>
               <div class="service-five__content">
                  <?php
                     if($icon){
                        print '<span class="service-five__icon"><i class="' . $icon . '"></i></span>';
                     }
                  ?>
                  <div class="service-five__content-inner">
                     <?php 
                        if($title){
                           print '<h3 class="service-five__title">' .  $title . '</h3>';
                        } 
                        if($desc){ print '<div class="service-five__desc">' . $desc . '</div>'; }  
                     ?>
                  </div>
               </div>
               <?php
                  if($link){ 
                     print '<a class="service-five__link" href="' . $link . '"></a>';
                  } 
               ?>
            </div>
         <?php } ?>  
         <?php if($style == 'style-6'){ ?>
            <div class="service-six__single">
               <?php if($image){?>
                 <div class="service-six__image"><img src="<?php print ($base_url . $image) ?>" alt="<?php print $title ?>"/></div>
               <?php } ?>
               <div class="service-six__content">
                   <span class="service-six__shape"></span>
                  <?php
                     if($icon){
                        print '<span class="service-six__icon"><i class="' . $icon . '"></i></span>';
                     }  
                     if($title){
                        print '<h3 class="service-six__title">' .  $title . '</h3>';
                     } 
                     if($desc){ 
                        print '<div class="service-six__desc">' . $desc . '</div>'; 
                     }  
                     if($link){ 
                        print '<div class="service-six__action"><a class="btn-readmore" href="' . $link . '">' . t('Read More') . '<i class="fas fa-arrow-right"></i></a></div>';
                     }
                  ?>
               </div>
               <?php
                  if($link){ 
                     print '<a class="service-six__link" href="' . $link . '"></a>';
                  } 
               ?>
            </div>
         <?php } ?>
      </div> 

      <?php return ob_get_clean();
      }
   }
endif;

