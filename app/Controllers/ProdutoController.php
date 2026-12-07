<?php

    require_once __DIR__ . '/../DAO/ProdutoDAO.php';
    require_once __DIR__ . '/../Models/Produto.php';
    require_once __DIR__ . '/../Config/Autenticador.php';
    require_once __DIR__ . '/../Config/Helper.php';

    Autenticador::iniciarSessao();

    class ProdutoController {
        private ProdutoDAO $produtoDAO;

        public function __construct() {
            $this->produtoDAO = new ProdutoDAO();
        }

        public function listar(): void {
            $nomeDoProduto = trim($_GET['nomeDoProduto'] ?? '');
            $categoria = trim($_GET['categoria'] ?? '');

            $produtos = $this->produtoDAO->listarCardapio($nomeDoProduto, $categoria);

            require __DIR__ . '/../Views/cardapio/cardapio.php';
        }

        public function listarInativo(): void {
            Autenticador::exigirAdmin();

            $nomeDoProduto = trim($_GET['nomeDoProduto'] ?? '');
            $categoria = trim($_GET['categoria'] ?? '');

            $produtos = $this->produtoDAO->listarInativos($nomeDoProduto, $categoria);

            require __DIR__ . '/../Views/cardapio/cardapio.php';
        }

        public function cadastrar(): void {
            Autenticador::exigirAdmin();

            $nomeDoProduto = trim($_POST['nomeDoProduto'] ?? '');
            $categoria = trim($_POST['categoria'] ?? '');
            $descricao = trim($_POST['descricao'] ?? '');
            $precoFormatado = str_replace(',', '.', trim($_POST['preco'] ?? ''));

            if (empty($nomeDoProduto) || empty($categoria) || $precoFormatado === '' || !is_numeric($precoFormatado) || (float) $precoFormatado < 0) {
                $_SESSION['erro'] = 'Preencha nome, categoria e um preço válido.';
                header('Location: index.php?rota=cardapio-cadastrar');
                exit;
            }

            try {
                $nomeImagem = Helper::salvarImagem($_FILES['imagem'] ?? [], 'produto_');
                $produto = new Produto(
                    nomeDoProduto: $nomeDoProduto,
                    categoria: $categoria,
                    descricao: $descricao,
                    preco: (float) $precoFormatado,
                    imagem: $nomeImagem
                );

                if ($this->produtoDAO->cadastrarProduto($produto)) {
                    $_SESSION['sucesso'] = 'Produto cadastrado com sucesso!';
                } else {
                    $_SESSION['erro'] = 'Erro ao cadastrar o produto no banco.';
                }
            } catch (Exception $e) {
                $_SESSION['erro'] = $e->getMessage();
            }

            header('Location: index.php?rota=cardapio');
            exit;
        }

        public function atualizar(): void {
            Autenticador::exigirAdmin();

            $id = (int) ($_POST['id'] ?? 0);
            $produtoAtual = $this->produtoDAO->buscarPorId($id);

            if (!$produtoAtual) {
                $_SESSION['erro'] = 'Produto não encontrado.';
                header('Location: index.php?rota=cardapio');
                exit;
            }

            $nomeDoProduto = !empty(trim($_POST['nomeDoProduto'] ?? '')) ? trim($_POST['nomeDoProduto']) : $produtoAtual->nomeDoProduto;
            $categoria     = !empty(trim($_POST['categoria'] ?? ''))     ? trim($_POST['categoria'])     : $produtoAtual->categoria;
            $descricao     = !empty(trim($_POST['descricao'] ?? ''))     ? trim($_POST['descricao'])     : $produtoAtual->descricao;

            $precoInput = str_replace(',', '.', trim($_POST['preco'] ?? ''));
            if ($precoInput !== '' && (!is_numeric($precoInput) || (float) $precoInput < 0)) {
                $_SESSION['erro'] = 'Informe um preço válido.';
                header("Location: index.php?rota=cardapio-editar&id={$id}");
                exit;
            }
            $preco = $precoInput !== '' ? (float) $precoInput : $produtoAtual->preco;

            try {
                $novaImagem = Helper::salvarImagem($_FILES['imagem'] ?? [], 'produto_');
                $imagemFinal = $novaImagem !== '' ? $novaImagem : $produtoAtual->imagem;

                $produto = new Produto(
                    id: $id,
                    nomeDoProduto: $nomeDoProduto,
                    categoria: $categoria,
                    descricao: $descricao,
                    preco: $preco,
                    imagem: $imagemFinal
                );

                if ($this->produtoDAO->atualizarProduto($produto)) {
                    $_SESSION['sucesso'] = 'Produto atualizado com sucesso!';
                } else {
                    $_SESSION['erro'] = 'Erro ao atualizar o produto no banco.';
                }
            } catch (Exception $e) {
                $_SESSION['erro'] = $e->getMessage();
            }

            header('Location: index.php?rota=cardapio');
            exit;
        }

        public function inativar(): void {
            Autenticador::exigirAdmin();

            $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

            if ($id > 0 && $this->produtoDAO->inativarProduto($id)) {
                $_SESSION['sucesso'] = 'Produto desativado com sucesso!';
            } else {
                $_SESSION['erro'] = 'Erro ao desativar o produto no banco.';
            }

            header('Location: index.php?rota=cardapio');
            exit;
        }

        public function ativar(): void {
            Autenticador::exigirAdmin();

            $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

            if ($id > 0 && $this->produtoDAO->ativarProduto($id)) {
                $_SESSION['sucesso'] = 'Produto ativado com sucesso!';
            } else {
                $_SESSION['erro'] = 'Erro ao ativar o produto no banco.';
            }

            header('Location: index.php?rota=cardapio');
            exit;
        }

        public function editar(): void {
            Autenticador::exigirAdmin();

            $id = (int) ($_GET['id'] ?? 0);
            $produto = $this->produtoDAO->buscarPorId($id);

            if (!$produto) {
                $_SESSION['erro'] = 'Produto não encontrado.';
                header('Location: index.php?rota=cardapio');
                exit;
            }

            require __DIR__ . '/../Views/cardapio/editar.php';
        }
    }