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

/* technicien/dashboard.html.twig */
class __TwigTemplate_76b8df85a9bf8ec91eef14a7f3d50d00 extends Template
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
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "technicien/dashboard.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "technicien/dashboard.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "technicien/dashboard.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        yield "Tableau de Bord - Receptionist";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "<div class=\"container py-5\">
    <div class=\"text-center mb-5\">
        <h2 class=\"fw-bold text-primary\">Bienvenue, ";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 8, $this->source); })()), "user", [], "any", false, false, false, 8), "nom", [], "any", false, false, false, 8), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 8, $this->source); })()), "user", [], "any", false, false, false, 8), "prenom", [], "any", false, false, false, 8), "html", null, true);
        yield "</h2>
        <p class=\"text-muted\">Voici un aperçu rapide de vos responsabilités</p>
    </div>

    <div class=\"row justify-content-center g-4\">
        <div class=\"col-md-4\">
            <div class=\"card border-0 shadow-sm text-center h-100\">
                <div class=\"card-body\">
                    <div class=\"mb-3\">
                        <i class=\"fas fa-tools fa-3x text-primary bg-light rounded-circle p-3\"></i>
                    </div>
                    <h5 class=\"card-title\">Pannes Assignées</h5>
                    <p class=\"fs-2 fw-bold\">";
        // line 20
        yield (((array_key_exists("total_pannes_assigned", $context) &&  !(null === $context["total_pannes_assigned"]))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["total_pannes_assigned"], "html", null, true)) : (0));
        yield "</p>
                    <a href=\"";
        // line 21
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("panne_index");
        yield "\" class=\"btn btn-outline-primary btn-sm\">Voir les pannes</a>
                </div>
            </div>
        </div>

        <div class=\"col-md-4\">
            <div class=\"card border-0 shadow-sm text-center h-100\">
                <div class=\"card-body\">
                    <div class=\"mb-3\">
                        <i class=\"fas fa-cogs fa-3x text-success bg-light rounded-circle p-3\"></i>
                    </div>
                    <h5 class=\"card-title\">Machines Actives</h5>
                    <p class=\"fs-2 fw-bold\">";
        // line 33
        yield (((array_key_exists("total_active_machines", $context) &&  !(null === $context["total_active_machines"]))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["total_active_machines"], "html", null, true)) : (0));
        yield "</p>
                    <a href=\"";
        // line 34
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("Receptionist_machine_list");
        yield "\" class=\"btn btn-outline-success btn-sm\">Voir les machines</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 📊 Chart Section -->
    <div class=\"row mt-5\">
        <div class=\"col-lg-6 offset-lg-3\">
            <div class=\"card border-0 shadow-sm\">
                <div class=\"card-body\">
                    <h5 class=\"text-center mb-4\">Répartition des Pannes</h5>
                    <canvas id=\"pannesChart\" height=\"280\"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 54
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 55
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
    <script src=\"https://cdn.jsdelivr.net/npm/chart.js\"></script>
    <script>
        const ctx = document.getElementById('pannesChart').getContext('2d');
        const pannesChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pannes Assignées', 'Machines Actives'],
                datasets: [{
                    label: 'Statistiques',
                    data: [";
        // line 65
        yield (((array_key_exists("total_pannes_assigned", $context) &&  !(null === $context["total_pannes_assigned"]))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["total_pannes_assigned"], "html", null, true)) : (0));
        yield ", ";
        yield (((array_key_exists("total_active_machines", $context) &&  !(null === $context["total_active_machines"]))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["total_active_machines"], "html", null, true)) : (0));
        yield "],
                    backgroundColor: ['#0d6efd', '#198754'],
                    borderWidth: 2
                }]
            },
            options: {
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 14 }
                        }
                    }
                }
            }
        });
    </script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "technicien/dashboard.html.twig";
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
        return array (  202 => 65,  188 => 55,  175 => 54,  145 => 34,  141 => 33,  126 => 21,  122 => 20,  105 => 8,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Tableau de Bord - Receptionist{% endblock %}

{% block body %}
<div class=\"container py-5\">
    <div class=\"text-center mb-5\">
        <h2 class=\"fw-bold text-primary\">Bienvenue, {{ app.user.nom }} {{ app.user.prenom }}</h2>
        <p class=\"text-muted\">Voici un aperçu rapide de vos responsabilités</p>
    </div>

    <div class=\"row justify-content-center g-4\">
        <div class=\"col-md-4\">
            <div class=\"card border-0 shadow-sm text-center h-100\">
                <div class=\"card-body\">
                    <div class=\"mb-3\">
                        <i class=\"fas fa-tools fa-3x text-primary bg-light rounded-circle p-3\"></i>
                    </div>
                    <h5 class=\"card-title\">Pannes Assignées</h5>
                    <p class=\"fs-2 fw-bold\">{{ total_pannes_assigned ?? 0 }}</p>
                    <a href=\"{{ path('panne_index') }}\" class=\"btn btn-outline-primary btn-sm\">Voir les pannes</a>
                </div>
            </div>
        </div>

        <div class=\"col-md-4\">
            <div class=\"card border-0 shadow-sm text-center h-100\">
                <div class=\"card-body\">
                    <div class=\"mb-3\">
                        <i class=\"fas fa-cogs fa-3x text-success bg-light rounded-circle p-3\"></i>
                    </div>
                    <h5 class=\"card-title\">Machines Actives</h5>
                    <p class=\"fs-2 fw-bold\">{{ total_active_machines ?? 0 }}</p>
                    <a href=\"{{ path('Receptionist_machine_list') }}\" class=\"btn btn-outline-success btn-sm\">Voir les machines</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 📊 Chart Section -->
    <div class=\"row mt-5\">
        <div class=\"col-lg-6 offset-lg-3\">
            <div class=\"card border-0 shadow-sm\">
                <div class=\"card-body\">
                    <h5 class=\"text-center mb-4\">Répartition des Pannes</h5>
                    <canvas id=\"pannesChart\" height=\"280\"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}

{% block javascripts %}
    {{ parent() }}
    <script src=\"https://cdn.jsdelivr.net/npm/chart.js\"></script>
    <script>
        const ctx = document.getElementById('pannesChart').getContext('2d');
        const pannesChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pannes Assignées', 'Machines Actives'],
                datasets: [{
                    label: 'Statistiques',
                    data: [{{ total_pannes_assigned ?? 0 }}, {{ total_active_machines ?? 0 }}],
                    backgroundColor: ['#0d6efd', '#198754'],
                    borderWidth: 2
                }]
            },
            options: {
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 14 }
                        }
                    }
                }
            }
        });
    </script>
{% endblock %}
", "technicien/dashboard.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\technicien\\dashboard.html.twig");
    }
}
