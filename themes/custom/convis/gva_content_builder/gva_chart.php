<?php 
if(!class_exists('element_gva_chart')):
   class element_gva_chart{
      public function render_form(){
         $fields = array(
            'type' => 'gsc_chart',
            'title' => ('Chart'),
            'fields' => array(
               array(
                  'id'        => 'title',
                  'type'      => 'text',
                  'title'     => t('Title'),
                  'admin'     => true
               ),
               array(
                  'id'        => 'percent',
                  'type'      => 'text',
                  'title'     => t('Percent'),
                  'desc'      => t('Number between 0-100'),
                  'class'     => 'width-1-2'
               ),
               array(
                  'id'        => 'width',
                  'type'      => 'text',
                  'title'     => t('Width'),
                  'desc'      => t('Number'),
                  'class'     => 'width-1-2'
               ),
               array(
                  'id'        => 'icon',
                  'type'      => 'text',
                  'title'     => t('Chart Icon'),
                  'desc'     => t('Use class icon font <a target="_blank" href="http://fontawesome.io/icons/">Icon Awesome</a>'),
               ),
               array(
                  'id'        => 'content',
                  'type'      => 'textarea',
                  'title'     => t('Chart Content'),
               ),
               array(
                  'id'        => 'color',
                  'type'      => 'text',
                  'title'     => t('Chart color'),
                  'class'     => 'width-1-2'
               ),
               array(
                  'id'        => 'style',
                  'type'      => 'select',
                  'title'     => t('Style'),
                  'options'   => array( 
                     'style-1' => t('Style 1'), 
                     'style-2' => t('Style 2'), 
                     'style-3' => t('Style 3'),
                     'style-4' => t('Style 4'), 
                  ),
                  'class'     => 'width-1-2'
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

      public static function render_content( $attr = array(), $content = '' ){
         extract(gavias_merge_atts(array(
            'title'           => '',
            'content'         => '',
            'percent'         => '',
            'width'           => '',
            'label'           => '',
            'icon'            => '',
            'color'           => '',
            'style'           => 'style-1',
            'animate'         => '',
            'animate_delay'   => '',
            'el_class'        => ''
         ), $attr));

         if(!$color) $color = '#3B7EFF';
         if($style) $el_class .= ' ' . $style;
         if($animate) $el_class .= ' wow ' . $animate; 
         ob_start();
         ?>
         <?php if($style == 'style-1'){ ?>
            <div class="widget gsc-chart chart-one__single <?php print $el_class ?>" <?php print gavias_content_builder_print_animate_wow('', $animate_delay) ?>>
               <div class="chart-one__content">
                  <?php if($icon){ ?>
                     <div class="chart-one__icon" <?php if($color) print 'style="color:'.$color.';"' ?>><i class="<?php print $icon ?>"></i></div>
                  <?php } ?>
                  <?php if($title){ ?>   
                     <h3 class="chart-one__title"><span><?php print $title; ?></span></h3>  
                  <?php } ?>  
                  <?php if($content){ ?>   
                     <div class="chart-one__content"><?php print $content; ?></div>
                  <?php } ?>   
               </div>
               <div class="chart-one__pieChart pieChart" data-bar-color="<?php print $color ?>" data-bar-width="<?php print $width ?>" data-percent="<?php print $percent ?>">
                  <span><?php print $percent; ?>%</span>  
               </div>
            </div>  
         <?php } ?>  
         <?php if($style == 'style-2'){ ?>
            <div class="widget gsc-chart chart-two__single <?php print $el_class ?>" <?php print gavias_content_builder_print_animate_wow('', $animate_delay) ?>>
               <div class="chart-two__content">
                  <?php if($title){ ?>   
                     <h3 class="chart-two__title"><span><?php print $title; ?></span></h3>  
                  <?php } ?>    
               
                  <div class="chart-two__pieChart pieChart" data-bar-color="<?php print $color ?>" data-bar-width="<?php print $width ?>" data-percent="<?php print $percent ?>">
                     <span><?php print $percent; ?>%</span>  
                  </div>
               </div>
            </div>  
         <?php } ?> 
         <?php if($style == 'style-3'){ ?>
            <div class="widget gsc-chart chart-three__single <?php print $el_class ?>" <?php print gavias_content_builder_print_animate_wow('', $animate_delay) ?>>
               <div class="chart-three__content">
                  <div class="chart-three__pieChart pieChart" data-bar-color="<?php print $color ?>" data-bar-width="<?php print $width ?>" data-percent="<?php print $percent ?>">
                     <span><?php print $percent; ?>%</span>  
                  </div>
                  <?php if($icon){ ?>
                     <div class="chart-one__icon" <?php if($color) print 'style="color:'.$color.';"' ?>><i class="<?php print $icon ?>"></i></div>
                  <?php } ?>
                  <?php if($title){ ?>   
                     <h3 class="chart-three__title"><span><?php print $title; ?></span></h3>  
                  <?php } ?> 
                  <?php if($content){ ?>   
                     <div class="chart-one__content"><?php print $content; ?></div>
                  <?php } ?>  
               </div>
            </div>  
         <?php } ?> 
         <?php return ob_get_clean() ?>    
         <?php
      }
   }
 endif;  



