<?php
/*
 * Author: Cédric BOUHOURS
 * This code is provided under the terms of the Creative Commons Attribution-NonCommercial-NoDerivatives 4.0 International License.
 * Attribution — You must give appropriate credit, provide a link to the license, and indicate if changes were made. You may do so in any reasonable manner, but not in any way that suggests the licensor endorses you or your use.
 * NonCommercial — You may not use the material for commercial purposes.
 * NoDerivatives — If you remix, transform, or build upon the material, you may not distribute the modified material.
 * No additional restrictions — You may not apply legal terms or technological measures that legally restrict others from doing anything the license permits.
 */

namespace applicationTest\generators;

use applicationTest\ApplicationDeTest;
use bfmw\Application;
use bfmw\core\PageGenerator;
use bfmw\templating\Templating;
use business\repository\Etudiants;

/**
 * Generator for the demo home page.
 */
class Lazy extends PageGenerator
{
    /**
     * Builds the welcome page generator with sample student data.
     *
     * @param ApplicationDeTest $application Current application instance to
     *                                       access authenticators and session
     *                                       state.
     */
    public function __construct(ApplicationDeTest $application)
    {
        parent::__construct(new Templating("lazy", "lazy.html"));
        $application->getAuthenticators()->breakSession();
        $this->engine->affectToHTML([
            "LAZY_PARAMETERS" => $this->paramGenerator->generateInline("param",["tag" => "lazyloading","params" => "someparam"]),
            "LAZY_PARAMETERS_TRIGGER" => $this->paramGenerator->generateInline("param",["tag" => "lazyloading_trigger","params" => "someparam"]),
            "LAZY_PARAMETERS_TRIGGER_FORM" => $this->paramGenerator->generateInline("param",["tag" => "lazyloading_trigger_form","params" => "someparam"]),
            "TOKEN_CSRF" => Application::$globalHelpers->csrf->generateInline("param","lazyloading", false)
            ]);
        $this->engine->generateCompleteHTML();
    }
}