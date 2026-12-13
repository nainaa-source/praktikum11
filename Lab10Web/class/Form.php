<?php
/**
 * Class Form (Praktikum 10 - PHP OOP)
 * Digunakan untuk membuat form HTML secara modular.
 */
class Form
{
    private $fields = [];
    private $action;
    private $submit = "Simpan";

    public function __construct($action = "", $submit = "Simpan")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $value = "", $required = true)
    {
        $this->fields[] = [
            'name'     => $name,
            'label'    => $label,
            'type'     => $type,
            'value'    => $value,
            'required' => $required
        ];
    }

    public function displayForm()
    {
        $actionAttr = htmlspecialchars($this->action, ENT_QUOTES, 'UTF-8');
        echo "<form action='{$actionAttr}' method='post' class='app-form'>";
        foreach ($this->fields as $field) {
            $name  = htmlspecialchars($field['name'], ENT_QUOTES, 'UTF-8');
            $label = htmlspecialchars($field['label'], ENT_QUOTES, 'UTF-8');
            $type  = htmlspecialchars($field['type'], ENT_QUOTES, 'UTF-8');
            $value = htmlspecialchars((string)$field['value'], ENT_QUOTES, 'UTF-8');
            $req   = $field['required'] ? "required" : "";

            echo "<div class='form-group'>";
            echo "<label for='{$name}'>{$label}</label>";
            if ($type === "textarea") {
                echo "<textarea id='{$name}' name='{$name}' rows='5' {$req}>{$value}</textarea>";
            } else {
                echo "<input type='{$type}' id='{$name}' name='{$name}' value='{$value}' {$req}>";
            }
            echo "</div>";
        }
        $submitLabel = htmlspecialchars($this->submit, ENT_QUOTES, 'UTF-8');
        echo "<button type='submit' class='btn btn-primary'>{$submitLabel}</button>";
        echo "</form>";
    }
}
