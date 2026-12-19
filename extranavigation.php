<?php
// ExtraNavigation extension, https://github.com/schulle4u/yellow-extranavigation

class YellowExtraNavigation {
    const VERSION = "1.0.0";
    public $yellow;         // access to API
    
    // Handle initialisation
    public function onLoad($yellow) {
        $this->yellow = $yellow;
    }
    
    // Handle page content element
    public function onParseContentElement($page, $name, $text, $attributes, $type) {
        $output = null;
        if ($name=="extranavigation" && $type=="general") {
            $htmlAttributes = $this->yellow->lookup->getHtmlAttributes($attributes);
            if (preg_match('/\bid\s*=\s*"([^"]*)"/', $htmlAttributes, $matches)) {
                $id = $matches[1];
            } else {
                $id = $name;
            }
            $output = "<div$htmlAttributes role=\"navigation\"";
            $label = str_replace("-", " ", $id);
            if (!is_string_empty($id)) $output .= " aria-label=\"".htmlspecialchars(ucfirst($label))."\"";
            $style = $page->get("extranavigation");
            if ($style) $output .= " data-extranavigation-style=\"".htmlspecialchars($style)."\"";
            $output .= ">\n";
            $output .= $this->parseMarkdown($page, $text)."\n";
            $output .= "</div>\n";
        }
        return $output;
    }

    // Handle page extra data
    public function onParsePageExtra($page, $name) {
        $output = null;
        if ($name=="header") {
            $assetLocation = $this->yellow->system->get("coreServerBase").$this->yellow->system->get("coreAssetLocation");
            $output = "<link rel=\"stylesheet\" type=\"text/css\" media=\"all\" href=\"{$assetLocation}extranavigation.css\" />\n";
        }
        return $output;
    }
    // Parses markdown text using the system's default parser
    private function parseMarkdown($page, $text) {
        $parser = $this->yellow->extension->get($this->yellow->system->get("parser"));
        $output = $parser->onParseContentRaw($page, $text);
        return $output;       
    }
}
