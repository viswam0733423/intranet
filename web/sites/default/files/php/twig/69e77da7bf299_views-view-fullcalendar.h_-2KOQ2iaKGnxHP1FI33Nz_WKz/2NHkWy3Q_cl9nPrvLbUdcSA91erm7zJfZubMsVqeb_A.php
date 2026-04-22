<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* modules/contrib/fullcalendar_view/templates/views-view-fullcalendar.html.twig */
class __TwigTemplate_f6625ddf12c71c783c12df184d5c9fe1 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 22
        $context["classes"] = [CoreExtension::getAttribute($this->env, $this->source,         // line 23
($context["options"] ?? null), "classes", [], "any", false, false, true, 23)];
        // line 26
        yield "<div";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 26), "html", null, true);
        yield ">
  <div class=\"js-drupal-fullcalendar\" data-calendar-view-index=\"";
        // line 27
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["view_index"] ?? null), "html", null, true);
        yield "\" data-calendar-view-name=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["view_id"] ?? null), "html", null, true);
        yield "\" data-calendar-display=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["display_id"] ?? null), "html", null, true);
        yield "\"></div>
  <div class=\"bottom-buttons fc-button-group\">
    ";
        // line 29
        if ((($tmp = ($context["showAddEvent"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 30
            yield "    <div class=\"fullcalendar-bottom-btn add-event-btn\">
        <a id=\"calendar-add-event\"  href=\"";
            // line 31
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("fullcalendar_view.add_event"));
            yield "?entity=";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["entity_id"] ?? null), "html", null, true);
            yield "&bundle=";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "bundle_type", [], "any", false, false, true, 31), "html", null, true);
            yield "&start_field=";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "start", [], "any", false, false, true, 31), "html", null, true);
            yield "&end_field=";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "end", [], "any", false, false, true, 31), "html", null, true);
            yield "&destination=";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<current>"));
            yield "\" class=\"use-ajax\" data-dialog-type=\"dialog\" data-dialog-renderer=\"off_canvas\" 
   data-dialog-options=\"{&quot;width&quot;:400}\">";
            // line 32
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Add event"));
            yield "</a>
    </div>
    ";
        }
        // line 35
        yield "    ";
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "languageSelector", [], "any", false, false, true, 35) == 1)) {
            // line 36
            yield "    <div class=\"fullcalendar-bottom-btn locale-selector\">
      <label for=\"locale-selector\">";
            // line 37
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Select Language:"));
            yield "</label>
      <select id='locale-selector-";
            // line 38
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["view_index"] ?? null), "html", null, true);
            yield "' data-calendar-view-index=\"";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["view_index"] ?? null), "html", null, true);
            yield "\"></select>
    </div>
    ";
        }
        // line 41
        yield "  </div>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["options", "attributes", "view_index", "view_id", "display_id", "showAddEvent", "entity_id"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/contrib/fullcalendar_view/templates/views-view-fullcalendar.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  104 => 41,  96 => 38,  92 => 37,  89 => 36,  86 => 35,  80 => 32,  66 => 31,  63 => 30,  61 => 29,  52 => 27,  47 => 26,  45 => 23,  44 => 22,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "modules/contrib/fullcalendar_view/templates/views-view-fullcalendar.html.twig", "/var/www/html/intranet_d11/web/modules/contrib/fullcalendar_view/templates/views-view-fullcalendar.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["set" => 22, "if" => 29];
        static $filters = ["escape" => 26, "t" => 32];
        static $functions = ["path" => 31];

        try {
            $this->sandbox->checkSecurity(
                ['set', 'if'],
                ['escape', 't'],
                ['path'],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
