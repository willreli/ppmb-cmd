### PPMB
#### (willreli)

Aqui vão alguns exemplos em **Markdown** (compatível com Parsedown) + explicações que você pode usar para documentar *como utilizar o Markdown* com Parsedown. Você pode adaptar isso no seu README, wiki, site ou documentação interna.

---

## 🛠 Exemplos de uso básico do Parsedown

```php
<?php
require 'Parsedown.php';

$Parsedown = new Parsedown();

// Converter Markdown para HTML
$textoMarkdown = "# Olá, **mundo**!\nEste é um _exemplo_ de **Parsedown**.";
$html = $Parsedown->text($textoMarkdown);

echo $html;
?>
```

No exemplo acima:

* `# Olá, **mundo**!` vira um `<h1>Olâ, <strong>mundo</strong>!</h1>`
* `_exemplo_` vira `<em>exemplo</em>`
* `**Parsedown**` vira `<strong>Parsedown</strong>`

Esse é o uso mínimo para converter uma string Markdown em HTML.

---

## 📄 Documentando sintaxe Markdown suportada

Você pode mostrar exemplos de sintaxe Markdown (que Parsedown suporta) dentro da sua documentação. A seguir, uma tabela com alguns elementos comuns:

| Elemento Markdown     | Sintaxe                                                        | Resultado HTML                                           |
| --------------------- | -------------------------------------------------------------- | -------------------------------------------------------- |
| Cabeçalhos            | `# Título nível 1` <br> `## Título nível 2`                    | `<h1>Título nível 1</h1>` <br> `<h2>Título nível 2</h2>` |
| Ênfase / ênfase forte | `*itálico*` ou `_itálico_` <br> `**negrito**` ou `__negrito__` | `<em>itálico</em>` <br> `<strong>negrito</strong>`       |
| Listas                | `- Item 1` <br> `* Item 2` <br> `1. Primeiro`                  | `<ul><li>Item 1</li> ...</ul>` ou `<ol>`                 |
| Links                 | `[Texto](https://exemplo.com)`                                 | `<a href="https://exemplo.com">Texto</a>`                |
| Imagens               | `![Alt](imagem.png)`                                           | `<img src="imagem.png" alt="Alt" />`                     |
| Blocos de código      | ```<br>código<br>```                                           | `<pre><code>código</code></pre>`                         |
| Citações              | `> Uma citação`                                                | `<blockquote>Uma citação</blockquote>`                   |
| Linhas horizontais    | `---` ou `***`                                                 | `<hr />`                                                 |

Você pode também mostrar exemplos “ao vivo” no seu guia:

````markdown
# Exemplo de título

Este é um parágrafo com **negrito**, *itálico* e `código inline`.

- Item de lista
- Outro item

> Aqui vai uma citação

[Link útil](https://parsedown.org/)

```php
// Bloco de código em PHP
echo "Olá, mundo!";
````

---

Linha horizontal:

---

Fim do exemplo.

````

---

## 🧩 Recursos extras e extensões possíveis com Parsedown

Você pode ainda documentar extensões ou usos mais avançados:

- Uso de *GitHub Flavored Markdown* (GFM) — Parsedown oferece suporte a algumas das extensões mais usadas, como tabelas, listas aninhadas, marcações com `~` (strikethrough), etc.
- Como estender Parsedown: criar uma classe que herda de `Parsedown` para sobrescrever métodos ou adicionar suportes customizados.
- Como ativar/desativar modos (por exemplo, desativar HTML embutido, permitir marcações extras).
- Exemplo de tratamento de segurança, escapando HTML, sanitização etc.

Por exemplo:

```php
class MeuParsedown extends Parsedown
{
    protected function inlineImage($Excerpt)
    {
        // exemplo: customizar o comportamento de imagem
        return parent::inlineImage($Excerpt);
    }
}

// uso
$md = new MeuParsedown();
echo $md->text("![Imagem](url.jpg)");
````

