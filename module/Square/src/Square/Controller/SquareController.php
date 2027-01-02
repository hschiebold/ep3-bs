<?php

namespace Square\Controller;

use Laminas\Mvc\Controller\AbstractActionController;

class SquareController extends AbstractActionController
{

    use \Base\Controller\ContainerAwareTrait;

    public function indexAction()
    {
        $dateStartParam = $this->params()->fromQuery('ds');
        $dateEndParam = $this->params()->fromQuery('de');
        $timeStartParam = $this->params()->fromQuery('ts');
        $timeEndParam = $this->params()->fromQuery('te');
        $squareParam = $this->params()->fromQuery('s');
        $flagParam = $this->params()->fromQuery('f');
        $jsonParam = $this->params()->fromQuery('json');

        $serviceManager = @$this->getServiceLocator();
        $squareProductManager = $serviceManager->get('Square\Manager\SquareProductManager');
        $squareValidator = $serviceManager->get('Square\Service\SquareValidator');

        $byproducts = $squareValidator->isBookable($dateStartParam, $dateEndParam, $timeStartParam, $timeEndParam, $squareParam);
        $byproducts['validator'] = $squareValidator;

        $products = $squareProductManager->getBySquare($byproducts['square']);
        $byproducts['products'] = $products;

        $byproducts['flag'] = $flagParam;

        if ($jsonParam == "true") {
            return $this->jsonViewModel($byproducts);
        }

        return $this->ajaxViewModel($byproducts);
    }

}
