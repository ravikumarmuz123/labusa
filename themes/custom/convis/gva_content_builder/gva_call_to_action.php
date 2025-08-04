<?php 

if(!class_exists('element_gva_call_to_action')):
   class element_gva_call_to_action{
      public function render_form(){
         $fields = array(
            'type' => 'gsc_call_to_action',
            'title' => t('Call to Action'),
            'fields' => array(
               array(
                  'id'        => 'title',
                  'type'      => 'text',
                  'title'     => t('Title'),
                  'admin'     => true,
               ),
               array(
                  'id'        => 'content',
                  'type'      => 'textarea',
                  'title'     => t('Content'),
                  'desc'      => t('HTML tags allowed.'),
               ),
               array(
                  'id'        => 'background',
                  'type'      => 'upload',
                  'title'     => t('Images'),
               ),

               array(
                 'id'        => 'info',
                 'type'      => 'info',
                 'title'      => 'Settings Button I'
               ),
               array(
                  'id'        => 'link',
                  'type'      => 'text',
                  'title'     => t('Link I'),
                  'class'     => 'width-1-3'
               ),
               array(
                  'id'        => 'button_title',
                  'type'      => 'text',
                  'title'     => t('Button Title I'),
                  'class'     => 'width-1-3'
               ),
               array(
                  'id'        => 'style_button',
                  'type'      => 'select',
                  'title'     => 'Style button I',
                  'options'   => array(
                     'btn-theme'    => 'Button Theme',
                     'btn-theme-second'  => 'Button Theme Second',
                     'btn-white'    => 'Button White',
                     'btn-black'    => 'Button Black',
                     'btn-inline'   => 'Button Inline'
                  ),
                  'default'    => '',
                  'class'     => 'width-1-3'
               ),

               array(
                 'id'        => 'info',
                 'type'      => 'info',
                 'title'      => 'Style'
               ),
               
               array(
                  'id'            => 'style',
                  'type'          => 'select',
                  'options'       => array(
                     'style-1'               => 'Style 01', 
                     'style-2'               => 'Style 02',
                  ),
                  'title'     => t('Style'),
                  'class'     => 'width-1-2'
               ),
                array(
                  'id'        => 'target',
                  'type'      => 'select',
                  'title'     => t('Open in new window'),
                  'desc'      => t('Adds a target="_blank" attribute to the link'),
                  'options'   => array( 'off' => 'Off', 'on' => 'On' ),
                  'class'     => 'width-1-2'
               ),
               array(
                 'id'        => 'info',
                 'type'      => 'info',
                 'title'      => 'Settings Video Link'
               ),
               array(
                  'id'        => 'link_video',
                  'type'      => 'text',
                  'title'     => t('Link Video (youtube/vimeo)')
               ),
              
               array(
                  'id'        => 'el_class',
                  'type'      => 'text',
                  'title'     => t('Extra class name'),
                  'desc'      => t('Style particular content element differently - add a class name and refer to it in custom CSS.'),
                  'class'     => 'width-1-3'
               ),
               array(
                  'id'        => 'animate',
                  'type'      => 'select',
                  'title'     => t('Animation'), 
                  'desc'      => t('Entrance animation for element'),
                  'options'   => gavias_content_builder_animate(),
                  'class'     => 'width-1-3'
               ), 
               array(
                  'id'        => 'animate_delay',
                  'type'      => 'select',
                  'title'     => t('Animation Delay'),
                  'options'   => gavias_content_builder_delay_wow(),
                  'desc'      => '0 = default',
                  'class'     => 'width-1-3'
               ), 
            ),                                       
         );
      return $fields;
      }

      function render_content( $attr = array(), $content = ''  ){
          global $base_url;
         extract(gavias_merge_atts(array(
            'title'           => '',
            'background'      => '',
            'content'         => '',
            'style'           => '',
            'link'            => '',
            'button_title'    => '',
            'style_button'    => 'btn-theme',
            'link_video'      => '',
            'target'          => '',
            'el_class'        => '',
            'animate'         => '',
            'animate_delay'   => ''
         ), $attr));
         
         // target
         if( $target =='on' ){
            $target = 'target="_blank"';
         } else {
            $target = false;
         }
         if($background) $background = $base_url . $background;  

         $class = array();
         $class[] = $el_class;

         if($animate) $class[] = 'wow ' . $animate; 
         $link = gavias_get_uri($link);
         ob_start();
      ?>
         <?php if($style == 'style-1'){ ?>
            <div class="widget call-to-action-one__single <?php print implode(' ', $class) ?>" <?php print gavias_content_builder_print_animate_wow('', $animate_delay) ?>>
               <div class="call-to-action-one__content" >
                  <?php if($link_video){ ?>
                     <div class="call-to-action-one__video"><a class="popup-video link-video" href="<?php print $link_video ?>"><i class="fa fa-play"></i></a></div>
                  <?php } ?> 
                  <div class="call-to-action-one__content-inner">
                     <?php if($title){ ?><h2 class="call-to-action-one__title"><?php print $title; ?></h2><?php } ?>
                     <?php if($content){ ?><div class="call-to-action-one__desc"><?php print $content; ?></div><?php } ?>
                  </div>
                  <div class="call-to-action-one__action">
                     <?php if($link){?>
                        <a href="<?php print $link ?>" class="<?php print $style_button ?>" <?php print $target ?>><span><?php print $button_title ?></span></a>   
                     <?php } ?>
                  </div>
               </div>
            </div>
         <?php } ?>
         <?php if($style == 'style-2'){ ?>
            <div class="widget call-to-action-two__single <?php print implode(' ', $class) ?>" <?php print gavias_content_builder_print_animate_wow('', $animate_delay) ?>>
               <div class="call-to-action-two__content" style="background-image:url('<?php print $background ?>')">                    
                  <?php if($title){ ?><h2 class="call-to-action-two__title"><?php print $title; ?></h2><?php } ?>
                  <div class="call-to-action-two__action">
                     <?php if($link){?>
                        <a href="<?php print $link ?>" class="<?php print $style_button ?>" <?php print $target ?>><?php print $button_title ?></a>   
                     <?php } ?>
                  </div>
               </div>
            </div>
         <?php } ?>

         <?php return ob_get_clean() ?>
       <?php
      }

   } 
endif;   
  



