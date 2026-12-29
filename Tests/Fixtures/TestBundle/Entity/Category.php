<?php

declare(strict_types=1);

/*
 * This file is part of the OrbitaleCmsBundle package.
 *
 * (c) Alexandre Rock Ancelet <alex@orbitale.io>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Orbitale\Bundle\CmsBundle\Tests\Fixtures\TestBundle\Entity;

use Orbitale\Bundle\CmsBundle\Entity\Category as BaseCategory;
use Doctrine\ORM\Mapping as ORM;
use Orbitale\Bundle\CmsBundle\Repository\CategoryRepository;

#[ORM\Table(name: 'orbitale_cms_categories')]
#[ORM\Entity(repositoryClass: CategoryRepository::class)]
class Category extends BaseCategory
{
    /**
     * @var int
     */
    #[ORM\Column(name: 'id', type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    protected $id;

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->id;
    }
}
