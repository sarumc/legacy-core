<?php

declare(strict_types=1);

namespace hoku\core\api\form\types;

use hoku\core\api\form\Form;

class ModalForm extends Form {

    /** @var string */
    private string $content = "";

    /** @param callable|null $callable */
    public function __construct(?callable $callable) {
        parent::__construct($callable);
        $this->data["type"] = "modal";
        $this->data["title"] = "";
        $this->data["content"] = $this->content;
        $this->data["button1"] = "";
        $this->data["button2"] = "";
    }

    /**
     * Set title of the form.
     *
     * @param string $title
     * @return void
     */
    public function setTitle(string $title) : void {
        $this->data["title"] = $title;
    }

    /**
     * Get form's title.
     *
     * @return string
     */
    public function getTitle() : string {
        return $this->data["title"];
    }

    /**
     * Get form's content.
     *
     * @return string
     */
    public function getContent() : string {
        return $this->data["content"];
    }

    /**
     * Set content into the form.
     *
     * @param string $content
     * @return void
     */
    public function setContent(string $content) : void {
        $this->data["content"] = $content;
    }

    /**
     * Set first button.
     *
     * @param string $text
     * @return void
     */
    public function setButton1(string $text) : void {
        $this->data["button1"] = $text;
    }

    /**
     * Get name of the first button.
     *
     * @return string
     */
    public function getButton1() : string {
        return $this->data["button1"];
    }

    /**
     * Set second button.
     *
     * @param string $text
     * @return void
     */
    public function setButton2(string $text) : void {
        $this->data["button2"] = $text;
    }

    /**
     * Get name of the second button.
     *
     * @return string
     */
    public function getButton2() : string {
        return $this->data["button2"];
    }
}