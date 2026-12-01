<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\ProductBarcodeWidget\Widget;

use Generated\Shared\Transfer\BarcodeResponseTransfer;
use Generated\Shared\Transfer\ProductViewTransfer;
use Spryker\Yves\Kernel\Widget\AbstractWidget;

/**
 * @method \SprykerShop\Yves\ProductBarcodeWidget\ProductBarcodeWidgetFactory getFactory()
 */
class ProductBarcodeWidget extends AbstractWidget
{
    public function __construct(ProductViewTransfer|string $product, ?string $barcodeGeneratorPlugin = null)
    {
        $this->addParameter('barcodeResponseTransfer', $this->getBarcodeResponseTransfer($product, $barcodeGeneratorPlugin));
    }

    public static function getName(): string
    {
        return 'ProductBarcodeWidget';
    }

    public static function getTemplate(): string
    {
        return '@ProductBarcodeWidget/views/barcode/barcode.twig';
    }

    protected function getBarcodeResponseTransfer(ProductViewTransfer|string $product, ?string $barcodeGeneratorPlugin): BarcodeResponseTransfer
    {
        $sku = $product instanceof ProductViewTransfer ? $product->requireSku()->getSku() : $product;

        return $this->getFactory()
            ->getProductBarcodeClient()
            ->generateBarcodeBySku($sku, $barcodeGeneratorPlugin);
    }
}
