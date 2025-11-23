<?php
namespace App\Controller;

use App\Exception\NotFoundException;
use App\Model\Advertisement;
use App\Service\Router;
use App\Service\Templating;

class AdvertisementController
{
    public function indexAction(Templating $templating, Router $router): ?string
    {
        $advertisements = Advertisement::findAll();
        $html = $templating->render('advertisement/index.html.php', [
            'advertisements' => $advertisements,
            'router' => $router,
        ]);
        return $html;
    }

    public function createAction(?array $requestPost, Templating $templating, Router $router): ?string
    {
        if ($requestPost) {
            $advertisement = Advertisement::fromArray($requestPost);
            $advertisement->save();

            $path = $router->generatePath('advertisement-index');
            $router->redirect($path);
            return null;
        } else {
            $advertisement = new Advertisement();
        }

        $html = $templating->render('advertisement/create.html.php', [
            'advertisement' => $advertisement,
            'router' => $router,
        ]);
        return $html;
    }

    public function editAction(int $advertisementId, ?array $requestPost, Templating $templating, Router $router): ?string
    {
        $advertisement = Advertisement::find($advertisementId);
        if (! $advertisement) {
            throw new NotFoundException("Missing advertisement with id $advertisementId");
        }

        if ($requestPost) {
            $advertisement->fill($requestPost);
            $advertisement->save();

            $path = $router->generatePath('advertisement-index');
            $router->redirect($path);
            return null;
        }

        $html = $templating->render('advertisement/edit.html.php', [
            'advertisement' => $advertisement,
            'router' => $router,
        ]);
        return $html;
    }

    public function showAction(int $advertisementId, Templating $templating, Router $router): ?string
    {
        $advertisement = Advertisement::find($advertisementId);
        if (! $advertisement) {
            throw new NotFoundException("Missing advertisement with id $advertisementId");
        }

        $html = $templating->render('advertisement/show.html.php', [
            'advertisement' => $advertisement,
            'router' => $router,
        ]);
        return $html;
    }

    public function deleteAction(int $advertisementId, Router $router): ?string
    {
        $advertisement = Advertisement::find($advertisementId);
        if (! $advertisement) {
            throw new NotFoundException("Missing advertisement with id $advertisementId");
        }

        $advertisement->delete();
        $path = $router->generatePath('advertisement-index');
        $router->redirect($path);
        return null;
    }
}

