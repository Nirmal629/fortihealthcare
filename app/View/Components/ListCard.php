<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ListCard extends Component
{
  public $cardHeader;
  public $addBtn;
  public $exportUrl;
  public $addBtnShow;
  public $exportBtnShow;
  public $headerShow;
  public $refreshBtnShow;
  /**
   * Create a new component instance.
   */
  public function __construct(string $cardHeader = '', string $baseRoute = '', bool $addBtnShow = true, bool $exportBtnShow = true, bool $headerShow = true, bool $refreshBtnShow = true)
  {
    $this->cardHeader = $cardHeader;
    $this->addBtnShow = $addBtnShow;
    $this->exportBtnShow = $exportBtnShow;
    $this->headerShow = $headerShow;
    $this->refreshBtnShow = $refreshBtnShow;
    if ($baseRoute != '') {
      $this->addBtn = $baseRoute . '.create';
      $this->exportUrl = $exportBtnShow ? ($baseRoute . '.export') : null;
    } else {
      $this->addBtn = null;
      $this->exportUrl = null;
    }
  }

  /**
   * Get the view / contents that represent the component.
   */
  public function render(): View|Closure|string
  {
    return view('components.list-card');
  }
}
