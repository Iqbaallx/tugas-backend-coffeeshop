<?php

class Form
{
    private $action;
    private $method;
    private $fields = [];

    public function __construct($action, $method = 'POST')
    {
        $this->action = $action;
        $this->method = $method;
    }

    /**
     * Menambahkan input tipe text
     */
    public function addTextField($name, $label)
    {
        $this->fields[] = ['type' => 'text', 'name' => $name, 'label' => $label];
    }

    /**
     * Menambahkan input tipe radio button
     */
    public function addRadioGroup($name, $label, $options = [])
    {
        $this->fields[] = ['type' => 'radio', 'name' => $name, 'label' => $label, 'options' => $options];
    }

    /**
     * Menambahkan input tipe checkbox
     */
    public function addCheckboxGroup($name, $label, $options = [])
    {
        $this->fields[] = ['type' => 'checkbox', 'name' => $name, 'label' => $label, 'options' => $options];
    }
    
    /**
     * Menambahkan dropdown/select
     */
    public function addSelectField($name, $label, $options = [])
    {
        $this->fields[] = ['type' => 'select', 'name' => $name, 'label' => $label, 'options' => $options];
    }

    /**
     * Menambahkan textarea
     */
    public function addTextareaField($name, $label)
    {
        $this->fields[] = ['type' => 'textarea', 'name' => $name, 'label' => $label];
    }

    /**
     * Merender dan menampilkan seluruh form
     */
    public function render()
    {
        echo '<form action="' . htmlspecialchars($this->action) . '" method="' . htmlspecialchars($this->method) . '">';

        foreach ($this->fields as $field) {
            echo '<div class="form-group">';
            echo '<label>' . $field['label'] . ':</label>';

            switch ($field['type']) {
                case 'text':
                    echo '<input type="text" name="' . $field['name'] . '" required>';
                    break;

                case 'radio':
                    foreach ($field['options'] as $value => $text) {
                        echo '<div><input type="radio" name="' . $field['name'] . '" value="' . $value . '" required> ' . $text . '</div>';
                    }
                    break;

                case 'checkbox':
                     foreach ($field['options'] as $value => $text) {
                        echo '<div><input type="checkbox" name="' . $field['name'] . '[]" value="' . $value . '"> ' . $text . '</div>';
                    }
                    break;

                case 'select':
                    echo '<select name="' . $field['name'] . '" required>';
                    echo '<option value="">-- Pilih --</option>';
                    foreach ($field['options'] as $value => $text) {
                        echo '<option value="' . $value . '">' . $text . '</option>';
                    }
                    echo '</select>';
                    break;

                case 'textarea':
                    echo '<textarea name="' . $field['name'] . '"></textarea>';
                    break;
            }
            echo '</div>';
        }
        
        echo '<button type="submit">Simpan Produk</button>';
        echo '</form>';
    }
}