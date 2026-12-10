<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($title ?? 'App') ?> - <?= e(\App\Core\Env::get('APP_NAME', 'App')) ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <link rel="stylesheet" href="<?= url('/css/estilo.css') ?>">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, Arial, sans-serif; background: #f4f5f7; color: #222; }
        nav { background: #1f2937; padding: 12px 24px; }
        nav a { color: #fff; margin-right: 18px; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        main { max-width: 960px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #e5e7eb; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; }
        .btn, button.btn { background: #2563eb; color: #fff; border: 0; padding: 8px 14px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 14px; }
        .actions { display: flex; gap: 12px; align-items: center; }
        .actions form { margin: 0; }
        button.link { background: none; border: 0; color: #2563eb; cursor: pointer; padding: 0; font-size: 14px; }
        button.danger { color: #dc2626; }
        .field { margin-bottom: 14px; display: flex; flex-direction: column; gap: 4px; }
        .field input[type=checkbox] { width: 18px; height: 18px; }
        input, select, textarea { padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
        .error { color: #dc2626; }
        .buttons { display: flex; gap: 16px; align-items: center; margin-top: 20px; }
        .flash { padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; }
        .flash.ok { background: #dcfce7; }
        .flash.error { background: #fee2e2; }
         /* Todo va dentro de .arq para no chocar con el layout del proyecto */
.arq {
  --azul: #1f497d;
  --azul-oscuro: #12294a;
  --azul-claro: #3b78c4;
  --dorado: #e8b93c;
  color: #1c2733;
}

.arq-etiqueta {
  font-size: .8rem;
  letter-spacing: .1em;
  text-transform: uppercase;
  color: var(--azul-claro);
  margin: 0 0 4px;
}
.arq h1 {
  font-size: 1.9rem;
  color: var(--azul);
  margin: 0 0 6px;
}
.arq-sub {
  color: #5b6b7d;
  margin: 0 0 18px;
}

/* Flujo */
.arq-flujo {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: center;
  gap: 6px;
  background: var(--azul-oscuro);
  border-radius: 10px;
  padding: 10px 12px;
  margin-bottom: 18px;
}
.arq-flujo span {
  background: rgba(255, 255, 255, .12);
  color: #fff;
  font-size: .85rem;
  padding: 4px 10px;
  border-radius: 999px;
}
.arq-flujo i { color: var(--dorado); font-style: normal; font-weight: 700; }

/* Capas */
.arq-capas {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 8px;
  margin-bottom: 18px;
}
.arq-grupo {
  text-align: center;
  font-size: .75rem;
  font-weight: 700;
  letter-spacing: .08em;
  text-transform: uppercase;
  color: var(--azul);
  border-bottom: 3px solid currentColor;
  padding-bottom: 4px;
}
.arq-grupo.g1 { grid-column: span 2; color: var(--azul-claro); }
.arq-grupo.g2 { grid-column: span 1; color: var(--azul); }
.arq-grupo.g3 { grid-column: span 2; color: var(--azul-oscuro); }

.arq-caja {
  position: relative;
  color: #fff;
  border-radius: 10px;
  padding: 14px 10px 12px;
  text-align: center;
  display: flex;
  flex-direction: column;
  gap: 2px;
}
.arq-caja b { font-size: 1rem; }
.arq-caja small { font-size: .78rem; opacity: .9; }
.arq-caja.g1 { background: var(--azul-claro); }
.arq-caja.g2 { background: var(--azul); }
.arq-caja.g3 { background: var(--azul-oscuro); }
.arq-caja em {
  position: absolute;
  top: -8px;
  right: -6px;
  width: 22px;
  height: 22px;
  border-radius: 50%;
  background: var(--dorado);
  color: var(--azul-oscuro);
  font-style: normal;
  font-weight: 800;
  font-size: .75rem;
  display: grid;
  place-items: center;
}

/* Equipo */
.arq-equipo {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 6px;
  border-top: 1px solid #e3e8ef;
  padding-top: 12px;
}
.arq-equipo strong { color: var(--azul); margin-right: 4px; }
.arq-equipo span {
  background: #eef3fa;
  color: var(--azul-oscuro);
  font-size: .8rem;
  padding: 4px 10px;
  border-radius: 999px;
}

@media (max-width: 700px) {
  .arq-capas { grid-template-columns: 1fr 1fr; }
  .arq-grupo { display: none; }
}

</style>
</head>
<body>
<nav>
    <a href="<?= url('') ?>">Inicio</a>
    <a href="<?= url('/products') ?>">Products</a>
    <!-- MENU -->
</nav>

<main>
    <?php if ($flash = \App\Core\Flash::pull()): ?>
        <div class="flash <?= e($flash['t']) ?>">
            <?= e($flash['m']) ?>
        </div>
    <?php endif; ?>

    <?= $content ?>
</main>
</body>
</html>
