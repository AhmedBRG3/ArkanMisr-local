<?php if (!defined('ABSPATH')) {
    die('Direct access forbidden.');
}



if (!class_exists('Oktan_Color')) {
    class Oktan_Color
    {
        public $hex;
        public $rgb;
        public $hsl;

        public function __construct($hex)
        {
            $hex = str_replace("#", "", $hex);
            $this->hex = $hex;
            $this->rgb = $this->hexToRgb($this->hex);
            $this->hsl = $this->toHSL($this->rgb);
        }
        public function back()
        {
            $this->rgb = $this->HSLtoRGB($this->hsl);
            $this->hex = $this->rgb2hex($this->rgb);
        }
        public function adjust_hue($newVal)
        {
            $this->hsl[0] += $newVal;
            $this->back();
        }
        public function saturate($newVal)
        {
            $this->hsl[1] += $newVal;
            $this->back();
        }
        public function desaturate($newVal)
        {
            $this->hsl[1] -= $newVal;
            $this->back();
        }
        public function lighten($newVal)
        {
            $this->hsl[2] += $newVal;
            $this->back();
        }
        public function darken($newVal)
        {
            $this->hsl[2] -= $newVal;
            $this->back();
        }
        public function get_all()
        {
            return array(
                'hex' => $this->hex,
                'rgb' => $this->rgb,
                'hls' => $this->hsl,
            );
        }
        public function hexToRgb($hex)
        {
            if (strlen($hex) == 3) {
                $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
                $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
                $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
            } else {
                $r = hexdec(substr($hex, 0, 2));
                $g = hexdec(substr($hex, 2, 2));
                $b = hexdec(substr($hex, 4, 2));
            }
            $rgb = array($r, $g, $b);
            return $rgb; // returns an array with the rgb values
        }
        public function rgbString()
        {
            return implode(", ", $this->rgb);
        }
        public function toHSL($rgb)
        {
            $red = $rgb[0];
            $green = $rgb[1];
            $blue = $rgb[2];
            $max = max($red, $green, $blue);
            $min = min($red, $green, $blue);

            $lightness = $max + $min;

            if ($max === $min) {
                $saturation = $hue = 0;
            } else {
                $diff = $max - $min;

                if ($lightness < 255) $saturation = $diff / $lightness;
                else $saturation = $diff / (510 - $lightness);

                if ($max === $red) $hue = 60 * ($green - $blue) / $diff;
                elseif ($max === $green) $hue = 60 * ($blue - $red) / $diff + 120;
                elseif ($max === $blue) $hue = 60 * ($red - $green) / $diff + 240;
            }

            return array(fmod($hue, 360), $saturation * 100, $lightness / 5.1);
        }
        public function hueToRGB($p, $q, $decHue)
        {
            if ($decHue < 0) $decHue += 1;
            else if ($decHue > 1) $decHue -= 1;

            if ($decHue * 6 < 1) return $p + ($q - $p) * $decHue * 6;
            if ($decHue * 2 < 1) return $q;
            if ($decHue * 3 < 2) return $p + ($q - $p) * (2 / 3 - $decHue) * 6;

            return $p;
        }
        // hue from 0 to 360, saturation and lightness from 0 to 100
        public function HSLtoRGB($hsl)
        {
            $hue = $hsl[0];
            $saturation = $hsl[1];
            $lightness = $hsl[2];
            if ($hue < 0) $hue += 360;

            $decHue = $hue / 360;
            $decSaturation = min(100, max(0, $saturation)) / 100;
            $decLightness = min(100, max(0, $lightness)) / 100;

            $q = $decLightness <= 0.5 ? $decLightness * ($decSaturation + 1) : $decLightness + $decSaturation - $decLightness * $decSaturation;
            $p = $decLightness * 2 - $q;

            $red = $this->hueToRGB($p, $q, $decHue + 1 / 3) * 255;
            $green = $this->hueToRGB($p, $q, $decHue) * 255;
            $blue = $this->hueToRGB($p, $q, $decHue - 1 / 3) * 255;

            return array(round($red), round($green), round($blue));
        }
        function rgb2hex($rgb)
        {
            $hex = '';
            $hex .= str_pad(dechex($rgb[0]), 2, "0", STR_PAD_LEFT);
            $hex .= str_pad(dechex($rgb[1]), 2, "0", STR_PAD_LEFT);
            $hex .= str_pad(dechex($rgb[2]), 2, "0", STR_PAD_LEFT);

            return $hex; // returns the hex value including the number sign (#)
        }
    }
}

if (!function_exists('oktan_get_root_colors_inline_styles_string')) {
    /**
     * Get ":root" colors inline styles string.
     */
    function oktan_get_root_colors_inline_styles_string()
    {
        $options = oktan_get_options();

        $color_defaults = array(
            'accent_color_1' => '#dd4454',
            'accent_color_2' => '#09445a',
            'accent_color_3' => '#dd9044',
            'accent_color_4' => '#ff0000',
            'darkgrey_color' => '#09445a',
            'dark_color'      => '#042b3d',
            'grey_color'      => '#f2f5f7',
            'font_color'      => '#999999',
        );
        $options['accent_color_1'] = !empty($options['accent_color_1']) ? $options['accent_color_1'] : $color_defaults['accent_color_1'];
        $options['accent_color_2'] = !empty($options['accent_color_2']) ? $options['accent_color_2'] : $color_defaults['accent_color_2'];
        $options['accent_color_3'] = !empty($options['accent_color_3']) ? $options['accent_color_3'] : $color_defaults['accent_color_3'];
        $options['accent_color_4'] = !empty($options['accent_color_4']) ? $options['accent_color_4'] : $color_defaults['accent_color_4'];
        $options['darkgrey_color'] = !empty($options['darkgrey_color']) ? $options['darkgrey_color'] : $color_defaults['darkgrey_color'];
        $options['dark_color'] = !empty($options['dark_color']) ? $options['dark_color'] : $color_defaults['dark_color'];
        $options['grey_color'] = !empty($options['grey_color']) ? $options['grey_color'] : $color_defaults['grey_color'];
        $options['font_color'] = !empty($options['font_color']) ? $options['font_color'] : $color_defaults['font_color'];

        $oktan_colors_string = '';

        // Accent colors from customizer
        $colorMain = sanitize_hex_color($options['accent_color_1']);
        $colorMain2 = sanitize_hex_color($options['accent_color_2']);
        $colorMain3 = sanitize_hex_color($options['accent_color_3']);
        $colorMain4 = sanitize_hex_color($options['accent_color_4']);
        $darkgreyColor = sanitize_hex_color($options['darkgrey_color']);
        $darkColor = sanitize_hex_color($options['dark_color']);
        $greyColor = sanitize_hex_color($options['grey_color']);
        $fontColor = sanitize_hex_color($options['font_color']);

        $oktan_colors_string .= '--colorMain:' . sanitize_hex_color($options['accent_color_1']) . ';';
        $oktan_colors_string .= '--colorMain2:' . sanitize_hex_color($options['accent_color_2']) . ';';
        $oktan_colors_string .= '--colorMain3:' . sanitize_hex_color($options['accent_color_3']) . ';';
        $oktan_colors_string .= '--colorMain4:' . sanitize_hex_color($options['accent_color_4']) . ';';
        $oktan_colors_string .= '--colorDarkGrey:' . sanitize_hex_color($options['darkgrey_color']) . ';';
        $oktan_colors_string .= '--colorDark:' . sanitize_hex_color($options['dark_color']) . ';';
        $oktan_colors_string .= '--colorGrey:' . sanitize_hex_color($options['grey_color']) . ';';
        $oktan_colors_string .= '--colorFont:' . sanitize_hex_color($options['font_color']) . ';';

        // Rgb
        $colorMainRgb     = new Oktan_Color($colorMain);
        $colorMain2Rgb    = new Oktan_Color($colorMain2);
        $colorMain3Rgb    = new Oktan_Color($colorMain3);
        $colorMain4Rgb    = new Oktan_Color($colorMain4);
        $darkgreyColorRgb    = new Oktan_Color($darkgreyColor);
        $darkColorRgb    = new Oktan_Color($darkColor);
        $greyColorRgb    = new Oktan_Color($greyColor);
        $fontColorRgb    = new Oktan_Color($fontColor);

        // colorRgb
        $oktan_colors_string .= '--colorMainRgb:' . $colorMainRgb->rgbString() . ';';
        $oktan_colors_string .= '--colorMain2Rgb:' . $colorMain2Rgb->rgbString() . ';';
        $oktan_colors_string .= '--colorMain3Rgb:' . $colorMain3Rgb->rgbString() . ';';
        $oktan_colors_string .= '--colorMain4Rgb:' . $colorMain4Rgb->rgbString() . ';';
        $oktan_colors_string .= '--colorDarkGreyRgb:' . $darkgreyColorRgb->rgbString() . ';';
        $oktan_colors_string .= '--colorDarkRgb:' . $darkColorRgb->rgbString() . ';';
        $oktan_colors_string .= '--colorGreyRgb:' . $greyColorRgb->rgbString() . ';';
        $oktan_colors_string .= '--fontColorRgb:' . $fontColorRgb->rgbString() . ';';

        // colorMainDarken10
        $colorMainDarken10 = new Oktan_Color($colorMain);
        $colorMainDarken10->darken(10);
        $oktan_colors_string .= '--colorMainDarken10:#' . $colorMainDarken10->hex . ';';

        // colorMainLighten10
        $colorMainLighten10 = new Oktan_Color($colorMain);
        $colorMainLighten10->lighten(10);
        $oktan_colors_string .= '--colorMainLighten10:#' . $colorMainLighten10->hex . ';';

        // colorDarkGreyDarken5
        $colorDarkGreyDarken5 = new Oktan_Color($darkgreyColor);
        $colorDarkGreyDarken5->darken(5);
        $oktan_colors_string .= '--colorDarkGreyDarken5:#' . $colorDarkGreyDarken5->hex . ';';

        // colorFontDarken7
        $colorFontDarken7 = new Oktan_Color($fontColor);
        $colorFontDarken7->darken(7);
        $oktan_colors_string .= '--colorFontDarken7:#' . $colorFontDarken7->hex . ';';

        // colorFontDarken10
        $colorFontDarken10 = new Oktan_Color($fontColor);
        $colorFontDarken10->darken(10);
        $oktan_colors_string .= '--colorFontDarken10:#' . $colorFontDarken10->hex . ';';

        // colorDarkLighten2
        $colorDarkLighten2 = new Oktan_Color($darkColor);
        $colorDarkLighten2->lighten(2);
        $oktan_colors_string .= '--colorDarkLighten2:#' . $colorDarkLighten2->hex . ';';

        // colorGreyDarken6
        $colorGreyDarken6 = new Oktan_Color($greyColor);
        $colorGreyDarken6->darken(6);
        $oktan_colors_string .= '--colorGreyDarken6:#' . $colorGreyDarken6->hex . ';';

        return $oktan_colors_string;
    }
}
