<?php 
if(!class_exists('element_gva_progress_work_list')):
   class element_gva_progress_work_list{
      public function render_form(){
         $fields = array(
            'type'      => 'gva_progress_work_list',
            'title'  => t('Progress Work List'), 
            'fields' => array(
               array(
                  'id'     => 'title',
                  'type'   => 'text',
                  'title'  => t('Title'),
                  'admin'  => true
               ),
               array(
                  'id'     => 'el_class',
                  'type'      => 'text',
                  'title'  => t('Extra class name'),
                  'class'     => 'width-1-3'
               ),
               array(
                  'id'            => 'style',
                  'type'          => 'select',
                  'options'       => array(
                     'style-1'               => 'Style 01', 
                     'style-2'               => 'Style 02', 
                     'style-3'               => 'Style 03', 
                  ),
                  'title'  => t('Style'),
                  'class'     => 'width-1-3'
               ),
               array(
                  'id'        => 'skin_text',
                  'type'      => 'select',
                  'title'     => 'Skin Text for box',
                  'options'   => array(
                     'text-dark'  => t('Text Dark'), 
                     'text-light' => t('Text Light')
                  ),
                  'class'     => 'width-1-3'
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
                  'options'   => gavias_content_builder_delay_aos(),
                  'desc'      => '0 = default',
                  'class'     => 'width-1-2'
               ), 
            ),                                           
         );
         for($i=1; $i<=8; $i++){
            $fields['fields'][] = array(
               'id'     => "info_{$i}",
               'type'   => 'info',
               'desc'   => "Information for item {$i}"
            );
            $fields['fields'][] = array(
               'id'        => "title_{$i}",
               'type'      => 'text',
               'title'     => t("Title {$i}")
            );
            $fields['fields'][] = array(
               'id'        => "icon_{$i}",
               'type'      => 'text',
               'title'     => t("Icon {$i}")
            );
            $fields['fields'][] = array(
               'id'        => "number_{$i}",
               'type'      => 'text',
               'title'     => t("Number {$i}")
            );
            $fields['fields'][] = array(
               'id'           => "content_{$i}",
               'type'         => 'textarea_without_html',
               'title'        => t("Content {$i}")
            );
            
         }
      return $fields;
      }

      public static function render_content( $attr = array(), $content = '' ){
         $default = array(
            'title'           => '',
            'el_class'        => '',
            'skin_text'       => '',
            'style'           => 'style-1',
            'animate'         => '',
            'animate_delay'   => ''
         );        
         for($i=1; $i<=8; $i++){
            $default["title_{$i}"] = '';
            $default["icon_{$i}"] = '';
            $default["number_{$i}"] = '';
            $default["content_{$i}"] = '';
         }
         extract(gavias_merge_atts($default, $attr)); 

         $classes = array();
         $classes[] = $skin_text;
         $classes[] = $el_class;
         $classes[] = $style;
         if($animate){
            $classes[] = 'wow';
            $classes[] = $animate;
         } 
         $class = implode(' ', $classes);

         $_id = 'workprocess-' . gavias_content_builder_makeid();
         
         ob_start();
         ?>


         <div class="gsc-workprocess-list <?php print $class ?>" id="<?php print $_id; ?>" <?php print gavias_content_builder_print_animate_wow('', $animate_delay) ?>>
            <ul class="service-timeline post-area">
               <?php for($i=1; $i<=8; $i++){ ?>
                  <?php 
                     $title = "title_{$i}";
                     $icon = "icon_{$i}";
                     $number = "number_{$i}";
                     $content = "content_{$i}";
                  ?>
                  <?php if(!empty($$title)){ ?>
                     <?php if($style == 'style-1'){ ?>
                        <li class="entry-timeline">
                           <div class="step-one__single">
                              <div class="step-one__icon"><span class="<?php print $$icon ?>"></span></div>    
                              <div class="step-one__content">
                                 <div class="step-one__title"><?php print $$title ?></div>
                                 <div class="step-one__content"><?php print $$content ?></div>  
                             </div>
                          </div> 
                        </li>
                        <li class="entry-timeline__icon">
                           <i aria-hidden="true" class="fas fa-arrow-right"></i>
                        </li>
                     <?php } ?>  
                     <?php if($style == 'style-2'){ ?>
                        <li class="entry-timeline">
                           <div class="step-two__single">
                              <div class="step-two__icon-inner">
                                 <div class="step-two__icon"><span class="<?php print $$icon ?>"></span></div> 
                                 <div class="step-two__number"><?php print $$number ?></div> 
                              </div>  
                              <div class="step-two__content">
                                 <div class="step-two__content-inner">
                                    <h3 class="step-two__title"><?php print $$title ?></h3>
                                    <div class="step-two__desc"><?php print $$content ?></div>  
                                 </div>
                             </div>
                          </div> 
                        </li>
                     <?php } ?>
                     <?php if($style == 'style-3'){ ?>
                        <li class="entry-timeline">
                           <div class="step-three__single">
                              <div class="step-three__number"><?php print $$number ?></div>  
                              <div class="step-three__content">
                                 <div class="step-three__content-inner">
                                    <div class="step-three__icon"><span class="<?php print $$icon ?>"></span></div> 
                                    <h3 class="step-three__title"><?php print $$title ?></h3>
                                    <div class="step-three__desc"><?php print $$content ?></div>  
                                 </div>
                             </div>
                          </div> 
                        </li>
                     <?php } ?>
                  <?php } ?>   
               <?php } ?>   
            </ul>
         </div>
         <?php return ob_get_clean() ?>
      <?php    
      }
      
   }

endif;