<?php

if (!function_exists('debugCode')) {
        function debugCode($r=array(),$f=TRUE){
                echo "<pre>";
                print_r($r);
                echo "</pre>";
        
                if($f==TRUE)
                        die;
        }
}

if (!function_exists('getActionAccess')) {
        function getActionAccess($str){
                /*
                        insert = is 
                        update = us
                        delete = d
                        view = w
                        query = qr
                        print = pvxf
                        confirm = m
                        cancel = c
                        gl = g
                        reopen = o
                        approve = a
                        close = e 
                 */
        }
}

if (!function_exists('getIcon')) {
       function getIcon($code){
                $icons = [
                        100 => 'file',
                        200 => 'starter-kit',
                        310 => 'table',
                        340 => 'bonus-kit',
                        400 => 'social',
                        500 => 'chat',
                        550 => 'chat',
                        600 => 'price',
                        700 => 'knowledgebase',
                        900 => 'icons',
                        2000 => 'icons'
                ];
                return $icons[$code];
        }
}

if (!function_exists('form_group')) {
      function form_group(string $label, string $fieldHtml, array $options = []): string
      {
            $id    = $options['id'] ?? null;
            $class = $options['class'] ?? 'mb-3';
            $hint  = $options['hint'] ?? null;

            $html  = "<div class=\"{$class}\">";

            if ($label) {
                  if ($id) {
                        $html .= form_label($label, $id, ['class' => 'form-label']);
                  } else {
                        $html .= "<label class=\"form-label\">{$label}</label>";
                  }
            }

            $html .= $fieldHtml;

            if ($hint) {
                  $html .= "<div class=\"form-text\">{$hint}</div>";
            }

            $html .= "</div>";

            return $html;
      }
}


if (!function_exists('form_ref_group')) {
    function form_ref_group(
        string $label,
        string $name,
        string $value,
        string $url,
        string $valueField,
        string $displayField,
        array $options = []
    ): string {

        $id          = $options['id'] ?? $name;
        $mode = $options['mode'] ?? 'single';
        $nameValue = $options['name_value'] ?? '';
        $placeholder = $options['placeholder'] ?? '';
        $btnClass    = $options['btnClass'] ?? 'btn-secondary';
        $modalTitle = $options['title'] ?? "Choose {$label}";

        $config = json_encode([
            'title'        => $modalTitle,
            'url'          => $url,
            'multiple'     => false,
            'valueField'   => $valueField,
            'displayField' => $displayField,
            'targetInput'  => "#{$id}",
            'mode' => $mode
        ]);

        if($mode === 'map'){
            $nameName = $name . '_name';
            return '
            <div class="mb-3">
                  <label class="form-label">'.$label.'</label>
                  <div class="input-group">
                        <input type="text" name="'.$name.'" id="'.$id.'" class="form-control" readonly value="'.$value.'">
                        <input type="text" name="'.$nameName.'" class="form-control"
                              data-map-display="'.$id.'" readonly value="'.$nameValue.'">
                        <button type="button" class="btn '.$btnClass.' btn-ref"
                              data-ref-config=\''.$config.'\'>
                              <i class="fa fa-search"></i>
                        </button>
                  </div>
            </div>';
      }

        return "
        <div class=\"mb-3\">
            " . form_label($label, $id, ['class' => 'form-label']) . "
            <div class=\"input-group\">
                " . form_input([
                    'name'        => $name,
                    'id'          => $id,
                    'class'       => 'form-control',
                    'value'       => $value,
                    'readonly'    => true,
                    'placeholder' => $placeholder
                ]) . "
                <button type=\"button\"
                        class=\"btn {$btnClass} btn-ref\"
                        data-ref-config='{$config}'>
                    <i class=\"fa fa-search\"></i>
                </button>
            </div>
        </div>
        ";
    }
}

if (!function_exists('form_ref_multi_group')) {

      function form_ref_multi_group(
      string $label,
      string $url,
      string $saveUrl,
      string $parentId,
      string $valueField,
      array $columns,
      array $options = []
      ): string {

      $modalTitle = $options['title'] ?? "Select {$label}";

      $config = json_encode([
            'title'        => $modalTitle,
            'url'          => $url,
            'multiple'     => true,
            'valueField'   => $valueField,
            'parentId'     => $parentId,
            'saveUrl'      => $saveUrl,
            'columns'      => $columns
      ]);

      return "
            <button type=\"button\"
                  class=\"btn btn-primary btn-ref\"
                  data-ref-config='{$config}'>
                  Add {$label}
            </button>
      ";
      }
}

if (! function_exists('ref_options')) {

    /**
     * Ambil option list dari digi_ref_data
     * ex: ref_options('MODULE_GROUP')
     */
    function ref_options(string $groupCode, bool $withEmpty = true)
    {
        $db = \Config\Database::connect();

        $rows = $db->query("
            SELECT ref_code, ref_label
            FROM digi_ref_data
            WHERE group_code = ?
            ORDER BY ref_order, ref_label
        ", [$groupCode])->getResultArray();

        $options = [];

        if ($withEmpty) {
            $options[''] = '-- Select --';
        }

        foreach ($rows as $r) {
            $options[$r['ref_code']] = $r['ref_label'];
        }

        return $options;
    }
}

if (! function_exists('get_user_fullname')) {
    function get_user_fullname(string $userId)
    {
        $db = \Config\Database::connect();

        $userFullname = $db->query("
            SELECT fullname
            FROM digi_user
            WHERE digi_user_id = ?
        ", [$userId])->getRow()->fullname;

        return $userFullname;
    }
}



