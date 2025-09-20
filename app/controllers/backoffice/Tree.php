<?php
/**
 * Author:      Felipe Medeiros
 * File:        Tree.php
 * Created in:  24/06/2016 - 14:46
 */
class Tree extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->user)
			redirect('backoffice/login');

		$this->params['module_name'] = 'Network';
		$this->breadcrumbs->push($this->params['module_name'], '/backoffice/tree');
	}
	public function index() { redirect('backoffice/tree/my_indicated'); }
	public function my_indicated()
	{
		$this->params['page_name'] = 'My nominees';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/tree/my_indicated');
		$this->content_view	= 'backoffice/tree/my_indicated';

		$this->params['indicated']	= User::all(['conditions' => ['enroller = ?', $this->user->id]]);
	}
	public function linear()
	{
		$this->params['page_name'] = 'Linear network';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/tree/linear');
		$this->content_view	= 'backoffice/tree/linear';
	}

	public function binary($id = false)
	{
	    if ($id !== false && ($id < $this->user->id))
        {
            redirect("backoffice/tree/binary/{$this->user->id}");
        }

        if (!$id)
            $id = $this->user->id;

        if (!($top = User::find(['conditions' => ['id = ?', $id]])))
            redirect('backoffice/tree/binary');

        /*
        $canSee = true;
        $searchId = $this->user->id;
        $sponsorLeft = null;
        while (true)
        {
            $sponsorLeft = Binarytree::findSponsorWithAnySide($searchId);

            if (empty($sponsorLeft))
            {
                break;
            }

            if ($sponsorLeft[0]->user_id == $id)
            {
                $canSee = false;
                break;
            }

            $searchId = $sponsorLeft[0]->user_id;
        }

        echo 'aversh: ' . (int)$canSee;


        exit('');
        */

        $this->params['page_name'] = 'Binary Tree';
        $this->breadcrumbs->push($this->params['page_name'], '/backoffice/tree/binary');
        $this->content_view	= 'backoffice/tree/binary';

        $this->params['top'] = $top;
	}
}