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

/* external_api/index.html.twig */
class __TwigTemplate_65a2f3bbdfc1f5143c56d83f307790c0 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 2
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "external_api/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "external_api/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 2);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "External API – OpenMeteo";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 7
        yield "    <h1>Prognoza z Open-Meteo</h1>

    ";
        // line 9
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 9, $this->source); })()), 'form_start');
        yield "
        ";
        // line 10
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 10, $this->source); })()), "latitude", [], "any", false, false, false, 10), 'row');
        yield "
        ";
        // line 11
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 11, $this->source); })()), "longitude", [], "any", false, false, false, 11), 'row');
        yield "
        ";
        // line 12
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 12, $this->source); })()), "submit", [], "any", false, false, false, 12), 'row');
        yield "
    ";
        // line 13
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 13, $this->source); })()), 'form_end');
        yield "

    ";
        // line 15
        if ((($tmp = (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 15, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 16
            yield "        <div class=\"alert alert-danger mt-3\">
            Błąd podczas pobierania danych: ";
            // line 17
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 17, $this->source); })()), "html", null, true);
            yield "
        </div>
    ";
        }
        // line 20
        yield "
    ";
        // line 21
        if ((($tmp = (isset($context["forecast"]) || array_key_exists("forecast", $context) ? $context["forecast"] : (function () { throw new RuntimeError('Variable "forecast" does not exist.', 21, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 22
            yield "        <hr>
        <h2>Wyniki</h2>

        ";
            // line 26
            yield "        ";
            $context["daily"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["forecast"]) || array_key_exists("forecast", $context) ? $context["forecast"] : (function () { throw new RuntimeError('Variable "forecast" does not exist.', 26, $this->source); })()), "daily", [], "any", false, false, false, 26);
            // line 27
            yield "        <table class=\"table table-striped mt-3\">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Temp max [°C]</th>
                    <th>Temp min [°C]</th>
                    <th>Opad [mm]</th>
                </tr>
            </thead>
            <tbody>
                ";
            // line 37
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(range(0, (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["daily"]) || array_key_exists("daily", $context) ? $context["daily"] : (function () { throw new RuntimeError('Variable "daily" does not exist.', 37, $this->source); })()), "time", [], "any", false, false, false, 37)) - 1)));
            foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                // line 38
                yield "                    <tr>
                        <td>";
                // line 39
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["daily"]) || array_key_exists("daily", $context) ? $context["daily"] : (function () { throw new RuntimeError('Variable "daily" does not exist.', 39, $this->source); })()), "time", [], "any", false, false, false, 39), $context["i"], [], "array", false, false, false, 39), "html", null, true);
                yield "</td>
                        <td>";
                // line 40
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["daily"]) || array_key_exists("daily", $context) ? $context["daily"] : (function () { throw new RuntimeError('Variable "daily" does not exist.', 40, $this->source); })()), "temperature_2m_max", [], "any", false, false, false, 40), $context["i"], [], "array", false, false, false, 40), "html", null, true);
                yield "</td>
                        <td>";
                // line 41
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["daily"]) || array_key_exists("daily", $context) ? $context["daily"] : (function () { throw new RuntimeError('Variable "daily" does not exist.', 41, $this->source); })()), "temperature_2m_min", [], "any", false, false, false, 41), $context["i"], [], "array", false, false, false, 41), "html", null, true);
                yield "</td>
                        <td>";
                // line 42
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["daily"]) || array_key_exists("daily", $context) ? $context["daily"] : (function () { throw new RuntimeError('Variable "daily" does not exist.', 42, $this->source); })()), "precipitation_sum", [], "any", false, false, false, 42), $context["i"], [], "array", false, false, false, 42), "html", null, true);
                yield "</td>
                    </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['i'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 45
            yield "            </tbody>
        </table>
    ";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "external_api/index.html.twig";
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
        return array (  189 => 45,  180 => 42,  176 => 41,  172 => 40,  168 => 39,  165 => 38,  161 => 37,  149 => 27,  146 => 26,  141 => 22,  139 => 21,  136 => 20,  130 => 17,  127 => 16,  125 => 15,  120 => 13,  116 => 12,  112 => 11,  108 => 10,  104 => 9,  100 => 7,  87 => 6,  64 => 4,  41 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/external_api/index.html.twig #}
{% extends 'base.html.twig' %}

{% block title %}External API – OpenMeteo{% endblock %}

{% block body %}
    <h1>Prognoza z Open-Meteo</h1>

    {{ form_start(form) }}
        {{ form_row(form.latitude) }}
        {{ form_row(form.longitude) }}
        {{ form_row(form.submit) }}
    {{ form_end(form) }}

    {% if error %}
        <div class=\"alert alert-danger mt-3\">
            Błąd podczas pobierania danych: {{ error }}
        </div>
    {% endif %}

    {% if forecast %}
        <hr>
        <h2>Wyniki</h2>

        {# Prosta prezentacja daily #}
        {% set daily = forecast.daily %}
        <table class=\"table table-striped mt-3\">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Temp max [°C]</th>
                    <th>Temp min [°C]</th>
                    <th>Opad [mm]</th>
                </tr>
            </thead>
            <tbody>
                {% for i in 0..(daily.time|length - 1) %}
                    <tr>
                        <td>{{ daily.time[i] }}</td>
                        <td>{{ daily.temperature_2m_max[i] }}</td>
                        <td>{{ daily.temperature_2m_min[i] }}</td>
                        <td>{{ daily.precipitation_sum[i] }}</td>
                    </tr>
                {% endfor %}
            </tbody>
        </table>
    {% endif %}
{% endblock %}
", "external_api/index.html.twig", "/Users/wojciechsawicki/Documents/aplikacje2/lab2/pogodynka/templates/external_api/index.html.twig");
    }
}
