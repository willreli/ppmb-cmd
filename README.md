# 📖 PPMB-CMS - Mini CMS em PHP com Parsedown

Este projeto é um **mini CMS** simples escrito em PHP que renderiza páginas em **Markdown** (`.md`) usando a biblioteca [Parsedown](https://parsedown.org/).

Ideal para criar **documentações, wikis ou sites estáticos** de forma rápida e leve, sem depender de bancos de dados.

---

## 🚀 Funcionalidades

- Renderização de arquivos `.md` em HTML
- Suporte a navegação via **URLs amigáveis** (`/pagina`) ou query string (`?page=pagina`)
- Estrutura de diretórios com `index.md` ou `default.md` como fallback
- Listagem automática do conteúdo de diretórios sem `index.md`
- Base URL configurável para rodar em subdiretórios
- `.htaccess` incluso para lidar com rewrites no Apache
- Arquivo `style.css` para personalização do layout

---

## 📂 Estrutura de pastas

```

ppmb-cms/
├── index.php        # Script principal que carrega arquivos .md
├── Parsedown.php    # Biblioteca de Markdown → HTML
├── .htaccess        # Regras do Apache (URLs amigáveis)
├── style.css        # Estilos básicos para o site
└── pages/           # Diretório com as páginas em Markdown
├── home.md
├── sobre/
│   └── index.md
└── tutoriais/
├── index.md
└── parsedown.md

````

---

## ⚙️ Como usar

1. **Clone o projeto**:

```bash
git clone https://seu-repositorio.git
cd ppmb-cms
````

2. **Coloque seus arquivos Markdown** dentro da pasta `pages/`.

3. **Certifique-se de que o Apache está com `mod_rewrite` habilitado**:

```bash
a2enmod rewrite
systemctl restart apache2
```

4. **Acesse no navegador**:

* `/` → carrega `home.md`
* `/sobre` → carrega `pages/sobre/index.md`
* `/tutoriais` → carrega `pages/tutoriais/index.md`
* `/tutoriais/parsedown` → carrega `pages/tutoriais/parsedown.md`

---

## 🎨 Personalização com style.css

O projeto inclui um arquivo **style.css** que define estilos básicos para o site.
Você pode editar esse arquivo para:

* Alterar fontes e cores
* Definir estilos de títulos e listas
* Ajustar margens e espaçamento
* Criar um layout customizado para sua documentação

Exemplo de adição no `style.css`:

```css
body {
  font-family: Arial, sans-serif;
  max-width: 800px;
  margin: auto;
  line-height: 1.6;
}

h1, h2, h3 {
  color: #333;
}

a {
  color: #0066cc;
  text-decoration: none;
}
```

---

## 🔀 Configuração do `.htaccess`

O projeto inclui um `.htaccess` que habilita URLs amigáveis:

```apache
<IfModule mod_rewrite.c>
  RewriteEngine On

  # Redireciona /william -> /~william preservando o restante do caminho
  RedirectMatch 301 ^/william(?:/(.*))?$ /~william/$1

  # --- regra de redirecionamento ---
  RewriteCond %{REQUEST_URI} ^/william(/.*)?$
  RewriteRule ^william(/.*)?$ /~william$1 [L,R=301]

  RewriteBase /~william

  # Se arquivo ou diretório não existir
  RewriteCond %{REQUEST_FILENAME} !-f
  RewriteCond %{REQUEST_FILENAME} !-d

  # Passa o caminho amigável para index.php
  RewriteRule ^(.*)$ index.php/$1 [L]
</IfModule>
```

### Explicação:

* `RedirectMatch` e `RewriteRule` garantem compatibilidade entre `/william` e `/~william`
* `RewriteBase /~william` define o diretório base do site
* Se o arquivo/diretório não existir, a requisição é enviada para `index.php`, que renderiza a página `.md` correspondente

---

## 🛠 Configuração extra

* **Base URL**
  No `index.php`, configure a variável:

  ```php
  $baseUrl = "/~william"; // caminho base do site
  ```

* **Segurança**
  O código já remove `..` do caminho (`path traversal`) para evitar acessos fora da pasta `pages`.

---

## 📜 Licença

Este projeto é distribuído sob a licença **MIT**. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

````

---

# ⚖️ LICENSE

```text
MIT License

Copyright (c) 2025 William Lima Reiznautt

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
````

