<?php 
	
	function get_day_and_month_rus($timestamp)
	{
		$month_declensions = [
            'January'   => 'Янв',
            'February'  => 'Фев',
            'March'     => 'Мар',
            'April'     => 'Апр',
            'May'       => 'Май',
            'June'      => 'Июн',
            'July'      => 'Июл',
            'August'    => 'Авг',
            'September' => 'Сен',
            'October'   => 'Окт',
            'November'  => 'Ноя',
            'December'  => 'Дек'
        ];

        $month = date('F', $timestamp);

        return date('j', $timestamp) . " " . $month_declensions[$month];
	}