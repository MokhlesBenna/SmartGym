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

/* abonne/receptionist/index.html.twig */
class __TwigTemplate_f2d7cae3a2ca8a6d9c615b9d25f9e109 extends Template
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
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "abonne/receptionist/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "abonne/receptionist/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "abonne/receptionist/index.html.twig", 1);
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

        yield "Gestion des abonnés";
        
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
        yield "<div class=\"container mt-4\">
  ";
        // line 8
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 8, $this->source); })()), "flashes", [], "any", false, false, false, 8));
        foreach ($context['_seq'] as $context["label"] => $context["messages"]) {
            // line 9
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["messages"]);
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 10
                yield "            <div class=\"alert alert-";
                yield ((($context["label"] == "error")) ? ("danger") : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["label"], "html", null, true)));
                yield " alert-dismissible fade show\" role=\"alert\">
                ";
                // line 11
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
                yield "
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 15
            yield "    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['messages'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 16
        yield "    <div class=\"card shadow-lg border-0 rounded-3\">
        <div class=\"card-header bg-transparent text-white d-flex justify-content-between align-items-center\">
            <h4 class=\"mb-0\"><i class=\"bi bi-people-fill\"></i> Liste des abonnés</h4>
            <a href=\"";
        // line 19
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonne_new");
        yield "\" class=\"btn btn-success\">
                <i class=\"bi bi-plus-circle\"></i> Créer un nouvel abonné
            </a>
        </div>

        <div class=\"card-body p-0\">
            <table class=\"table table-hover table-bordered align-middle mb-0\">
                <thead class=\"table-dark\">
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Sexe</th>
                        <th>Date de naissance</th>
                        <th>Sport</th>
                        <th>Type de forfait</th>
                        <th>Remarques santé</th>
                        <th>Date d'inscription</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                ";
        // line 41
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["abonnes"]) || array_key_exists("abonnes", $context) ? $context["abonnes"] : (function () { throw new RuntimeError('Variable "abonnes" does not exist.', 41, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["abonne"]) {
            // line 42
            yield "                    <tr>
                        <td>";
            // line 43
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "nom", [], "any", false, false, false, 43), "html", null, true);
            yield "</td>
                        <td>";
            // line 44
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "prenom", [], "any", false, false, false, 44), "html", null, true);
            yield "</td>
                        <td>";
            // line 45
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "sexe", [], "any", false, false, false, 45), "html", null, true);
            yield "</td>
                        <td>";
            // line 46
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "dateNaissance", [], "any", false, false, false, 46)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "dateNaissance", [], "any", false, false, false, 46), "Y-m-d"), "html", null, true)) : (""));
            yield "</td>
                        <td>";
            // line 47
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "sport", [], "any", false, false, false, 47), "html", null, true);
            yield "</td>
                        <td>";
            // line 48
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "forfait", [], "any", false, false, false, 48)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "forfait", [], "any", false, false, false, 48), "nom", [], "any", false, false, false, 48), "html", null, true)) : (""));
            yield "</td>
                        <td>";
            // line 49
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "remarquesSante", [], "any", false, false, false, 49)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "remarquesSante", [], "any", false, false, false, 49), "html", null, true)) : ("Aucune"));
            yield "</td>
                        <td>";
            // line 50
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "dateInscription", [], "any", false, false, false, 50)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "dateInscription", [], "any", false, false, false, 50), "Y-m-d"), "html", null, true)) : (""));
            yield "</td>
                        <td>
                            ";
            // line 52
            $context["statusLabel"] = ((CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "status", [], "any", false, false, false, 52)) ? (Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "status", [], "any", false, false, false, 52))) : (""));
            // line 53
            yield "                            ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "status", [], "any", false, false, false, 53) == "actif")) {
                // line 54
                yield "                                <span class=\"badge bg-success\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["statusLabel"]) || array_key_exists("statusLabel", $context) ? $context["statusLabel"] : (function () { throw new RuntimeError('Variable "statusLabel" does not exist.', 54, $this->source); })()), "html", null, true);
                yield "</span>
                            ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 55
$context["abonne"], "status", [], "any", false, false, false, 55) == "inactif")) {
                // line 56
                yield "                                <span class=\"badge bg-secondary\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["statusLabel"]) || array_key_exists("statusLabel", $context) ? $context["statusLabel"] : (function () { throw new RuntimeError('Variable "statusLabel" does not exist.', 56, $this->source); })()), "html", null, true);
                yield "</span>
                            ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 57
$context["abonne"], "status", [], "any", false, false, false, 57) == "suspendu")) {
                // line 58
                yield "                                <span class=\"badge bg-warning text-dark\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["statusLabel"]) || array_key_exists("statusLabel", $context) ? $context["statusLabel"] : (function () { throw new RuntimeError('Variable "statusLabel" does not exist.', 58, $this->source); })()), "html", null, true);
                yield "</span>
                            ";
            } else {
                // line 60
                yield "                                <span class=\"badge bg-light text-dark\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["statusLabel"]) || array_key_exists("statusLabel", $context) ? $context["statusLabel"] : (function () { throw new RuntimeError('Variable "statusLabel" does not exist.', 60, $this->source); })()), "html", null, true);
                yield "</span>
                            ";
            }
            // line 62
            yield "                        </td>
                        <td class=\"d-flex gap-1\">
                            <a href=\"";
            // line 64
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonne_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "id", [], "any", false, false, false, 64)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-info\">
                                <i class=\"bi bi-eye\"></i>
                            </a>
                            <a href=\"";
            // line 67
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonne_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "id", [], "any", false, false, false, 67)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-warning\">
                                <i class=\"bi bi-pencil-square\"></i>
                            </a>
                            <form method=\"post\"
                                  action=\"";
            // line 71
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonne_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "id", [], "any", false, false, false, 71)]), "html", null, true);
            yield "\"
                                  onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer cet abonné ?');\"
                                  style=\"display:inline-block;\">
                                <input type=\"hidden\" name=\"_token\" value=\"";
            // line 74
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, $context["abonne"], "id", [], "any", false, false, false, 74))), "html", null, true);
            yield "\">
                                <button class=\"btn btn-sm btn-danger\">
                                    <i class=\"bi bi-trash\"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                ";
            $context['_iterated'] = true;
        }
        // line 81
        if (!$context['_iterated']) {
            // line 82
            yield "                    <tr>
                        <td colspan=\"10\" class=\"text-center text-muted\">Aucun enregistrement trouvé.</td>
                    </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['abonne'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 86
        yield "                </tbody>
            </table>
        </div>
    </div>
</div>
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
        return "abonne/receptionist/index.html.twig";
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
        return array (  282 => 86,  273 => 82,  271 => 81,  259 => 74,  253 => 71,  246 => 67,  240 => 64,  236 => 62,  230 => 60,  224 => 58,  222 => 57,  217 => 56,  215 => 55,  210 => 54,  207 => 53,  205 => 52,  200 => 50,  196 => 49,  192 => 48,  188 => 47,  184 => 46,  180 => 45,  176 => 44,  172 => 43,  169 => 42,  164 => 41,  139 => 19,  134 => 16,  128 => 15,  118 => 11,  113 => 10,  108 => 9,  103 => 8,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Gestion des abonnés{% endblock %}

{% block body %}
<div class=\"container mt-4\">
  {# Affichage des messages flash #}
    {% for label, messages in app.flashes %}
        {% for message in messages %}
            <div class=\"alert alert-{{ label == 'error' ? 'danger' : label }} alert-dismissible fade show\" role=\"alert\">
                {{ message }}
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>
            </div>
        {% endfor %}
    {% endfor %}
    <div class=\"card shadow-lg border-0 rounded-3\">
        <div class=\"card-header bg-transparent text-white d-flex justify-content-between align-items-center\">
            <h4 class=\"mb-0\"><i class=\"bi bi-people-fill\"></i> Liste des abonnés</h4>
            <a href=\"{{ path('receptionist_abonne_new') }}\" class=\"btn btn-success\">
                <i class=\"bi bi-plus-circle\"></i> Créer un nouvel abonné
            </a>
        </div>

        <div class=\"card-body p-0\">
            <table class=\"table table-hover table-bordered align-middle mb-0\">
                <thead class=\"table-dark\">
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Sexe</th>
                        <th>Date de naissance</th>
                        <th>Sport</th>
                        <th>Type de forfait</th>
                        <th>Remarques santé</th>
                        <th>Date d'inscription</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                {% for abonne in abonnes %}
                    <tr>
                        <td>{{ abonne.nom }}</td>
                        <td>{{ abonne.prenom }}</td>
                        <td>{{ abonne.sexe }}</td>
                        <td>{{ abonne.dateNaissance ? abonne.dateNaissance|date('Y-m-d') : '' }}</td>
                        <td>{{ abonne.sport }}</td>
                        <td>{{ abonne.forfait ? abonne.forfait.nom : '' }}</td>
                        <td>{{ abonne.remarquesSante ?: 'Aucune' }}</td>
                        <td>{{ abonne.dateInscription ? abonne.dateInscription|date('Y-m-d') : '' }}</td>
                        <td>
                            {% set statusLabel = abonne.status ? abonne.status|capitalize : '' %}
                            {% if abonne.status == 'actif' %}
                                <span class=\"badge bg-success\">{{ statusLabel }}</span>
                            {% elseif abonne.status == 'inactif' %}
                                <span class=\"badge bg-secondary\">{{ statusLabel }}</span>
                            {% elseif abonne.status == 'suspendu' %}
                                <span class=\"badge bg-warning text-dark\">{{ statusLabel }}</span>
                            {% else %}
                                <span class=\"badge bg-light text-dark\">{{ statusLabel }}</span>
                            {% endif %}
                        </td>
                        <td class=\"d-flex gap-1\">
                            <a href=\"{{ path('receptionist_abonne_show', {'id': abonne.id}) }}\" class=\"btn btn-sm btn-info\">
                                <i class=\"bi bi-eye\"></i>
                            </a>
                            <a href=\"{{ path('receptionist_abonne_edit', {'id': abonne.id}) }}\" class=\"btn btn-sm btn-warning\">
                                <i class=\"bi bi-pencil-square\"></i>
                            </a>
                            <form method=\"post\"
                                  action=\"{{ path('receptionist_abonne_delete', {'id': abonne.id}) }}\"
                                  onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer cet abonné ?');\"
                                  style=\"display:inline-block;\">
                                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('delete' ~ abonne.id) }}\">
                                <button class=\"btn btn-sm btn-danger\">
                                    <i class=\"bi bi-trash\"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                {% else %}
                    <tr>
                        <td colspan=\"10\" class=\"text-center text-muted\">Aucun enregistrement trouvé.</td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        </div>
    </div>
</div>
{% endblock %}
", "abonne/receptionist/index.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\abonne\\receptionist\\index.html.twig");
    }
}
