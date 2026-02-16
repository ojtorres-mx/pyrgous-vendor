	globalThis.productCodeSet = new Set();
	
	document.addEventListener('DOMContentLoaded', (event) => 
	{
		setUpMainMenuOptions();
		showLocalOrders();
		showRemoteOrders();
		initialize();

		// Get the modal element
		const modal = document.getElementById("myModal");

		// Get the <Btn> element that closes the modal
		const closeBtn = document.getElementById("closeBtn");
		
		// Function to open the modal
		function openModal() {
			modal.style.display = "block";
		}

		// Function to close the modal
		function closeModal() {
			modal.style.display = "none";
		}

		// When the user clicks on <Btn>, close the modal
		closeBtn.addEventListener('click', closeModal);

		// When the user clicks anywhere outside of the modal, close it
		window.addEventListener('click', function(event) 
		{
			if (event.target === modal) { closeModal(); }
		});
	});

	//------------------------------------------------------------------------------------------------------------
	const formattedAmountUSD = (amount) => new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(amount);

	
	async function fetchData(url = 'http://backend-api.local/public/api/prods')  // 'http://backend-api.local/public/api/prods') //'http://backend-api.local/public/products') 
	{
	  try 
	  {
		console.log('fetchData - Fetching data from URL:', url);
		// 1. Fetch the resource from the API URL
		const response = await fetch(url, 
		{
			method: 'GET',
			credentials: 'include' // This is necessary for the browser to send credentials
		})

		// 2. Check if the request was successful (status in the 200 range)
		if (!response.ok) {
		  throw new Error(`HTTP error! Status: ${response.status}`);
		}

		// 3. Parse the response body as JSON
		const data = await response.json();

		// 4. Use the retrieved data
		console.log('Data from server API:', data);
		return data;

	  } catch (error) {
		// Handle network errors or other issues
		console.error('Error fetching data:', error.message);
	  }
	}



	//------------------------------------------------------------------------------------------------------------
	/*
	*		
	*	Global Set Helper functions
	*	
	*/
	function addToGlobalSet(item) 		{ globalThis.productCodeSet.add(item); }
	
	function deleteFromGlobalSet(item) 	{ globalThis.productCodeSet.delete(item); productCodeSetInit();}
	
	function checkValue(value) 			{ return globalThis.productCodeSet.has(value); }// Can access the global Set

	
	/* ------------------------------------------------------------------------------------------------------------
	*
	*	order Template
	*
	*/
	function orderTemplate()
	{
		const user_code = document.getElementById('huser_code').value;
		const user_name = document.getElementById('huser_name').value;
		
		const orderObj = 
		{
			status_code			: 'O',    // Open
			status_name			: 'Open', 
			created_at			: getCurrentDateFormatted(),
			delivery_date		: '',
			created_by_code		: user_code,
			created_by_name		: user_name,
			order_number		: '',
			customer_code		: '',
			customer_name		: '',
			products			: [],
		};
		
		return orderObj;
	}
	
	
	
	/* ------------------------------------------------------------------------------------------------------------
	*
	*	Create the 'Products Order' to be sent to he Server.
	*
	*/
	function getFinalOrder()
	{
		if ( ! itemExists('order') ) return false;
		
		let order = get_Local_Storage_Item('order');
		
		const newArray = order.products.map(obj => 
		{
		  // Destructure the desired properties from the original object
		  const { id, qty, uom_code, price } = obj;
		  
		  // Return a new object with only these properties
		  return { id, qty, uom_code, price }; 
		});
		
		
		const orderObj = 
		{
			status_code			: order.status_code, 
			created_at			: order.created_at,
			delivery_date		: order.delivery_date,
			created_by_code		: order.created_by_code,
			order_number		: order.order_number,
			customer_code		: order.customer_code,
			products			: structuredClone(newArray),
		};
		
		return orderObj;
	}	
	
	
	
	/*
	*		
	*	Force a Click in Element
	*	
	*/
	function triggerLinkClick(elm) 
	{
		const linkElement = document.getElementById(elm);
		linkElement.click();
	}	
	
	
	/*
	*		
	*	Clear the Products Table Body 
	*	
	*/
	function clearTableBody() 
	{
		const tableBody = document.getElementById("tableBody");
		tableBody.innerHTML = "";
	}
	
	
	/*
	*		
	*	Clear the Local Orders Table Body 
	*	
	*/
	function clearLocalOrdersTableBody() 
	{
		const tableBody = document.getElementById("a_tableBody");
		tableBody.innerHTML = "";
	}

	
	/*
	*		
	*	Clear the Remote Orders Table Body 
	*	
	*/
	function clearRemoteOrdersTableBody() 
	{
		const tableBody = document.getElementById("r_tableBody");
		tableBody.innerHTML = "";
	}
	
	
	
	/*
	*
	*	check if an item exists in localStorage
	*	
	*/
	function itemExists(keyName)
	{
		if (typeof(Storage) !== "undefined") return (Object.prototype.hasOwnProperty.call(localStorage, keyName)) ? true:false ;
		else 
		{
			// LocalStorage is not supported
			console.log("Sorry, your browser does not support Web Storage...");
			return false;
		}
	}
	
	
	
	/*
	*
	*	Get Total Products in Order
	*	
	*/
	function getTotalProducts()
	{
		if ( !itemExists('order') ) return 0 ;
		const order = get_Local_Storage_Item('order');
		return order.products.length > 0 ? order.products.length:false ;
	}
	
	function orderHasProducts() 		
	{ 
		return getTotalProducts() ? true:false;
	}; 
	
	
	
	/*
	*
	*	check if an item exists in localStorage
	*	IMPORTANT CHECK IF THE ORDER IS NOT EMPTY IN itemExists
	*/
	function getOrderNumber()
	{
		if ( !itemExists('order') ) return false ;
		const order = get_Local_Storage_Item('order');
		return order.order_number !== '' ? order.order_number:false;
	}
	
	
	
	
	/*
	*
	*	set an 'order' in localStorage
	*
	*/
	function set_Local_Storage_Item(keyName=null, keyValue=null)
	{	
		if( !keyName || !keyValue ) return false;
		// Store the object (serialize to JSON string first)
		localStorage.setItem(keyName, JSON.stringify(keyValue));
		return true;
	}
	
	
	/*
	*
	*	get the 'order' from localStorage
	*
	*/
	function  get_Local_Storage_Item(keyName)
	{
		// Retrieve and parse the object back from the JSON string
		const storedOrder = JSON.parse(localStorage.getItem(keyName));
		return storedOrder;
	}
	
	/*
	*		
	*	Get Current Date Formatted
	*	
	*/
	function getCurrentDateFormatted() {
	  const today = new Date();
	  
	  // Get the full year and take the last two digits
	  const year = today.getFullYear(); 
	  
	  // getMonth() returns 0-based index, so add 1
	  const month = (today.getMonth() + 1).toString().padStart(2, '0'); 
	  
	  // getDate() returns the day of the month
	  const day = today.getDate().toString().padStart(2, '0'); 
	  
	  // Combine the components into the YY/MM/DD format
	  return `${year}/${month}/${day}`;
	}

	/*
	*		
	*	Format Current Date and Time
	*	
	*/
	function formatCurrentDateTime() {
	  const now = new Date();

	  // Get date components
	  const day = String(now.getDate()).padStart(2, '0');
	  const year = now.getFullYear();

	  // Get month name
	  const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
						  "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
	  const month = monthNames[now.getMonth()];

	  // Get time components
	  const hours = String(now.getHours()).padStart(2, '0');
	  const minutes = String(now.getMinutes()).padStart(2, '0');
	  const seconds = String(now.getSeconds()).padStart(2, '0');

	  // Assemble the final string
	  const formattedDateTime = `${day}-${month}-${year} ${hours}:${minutes}:${seconds}`;

	  return formattedDateTime;
	}
	
	
	
	
	/*
	*
	*	this is a one-time job to create the
	*   empty 'saved' array in LocalStorage
	*
	*/
	function createSavedItemInLocalStorage()
	{
		const saved = [];
		set_Local_Storage_Item('saved', saved);
	}
	
	
	
	
	/*
	*
	*	initialize the global 'product Code Set'
	*   clearTableBody() with info from LocalStorage, if any
	*
	*/
	function initialize()
	{	
		const UpDown = document.getElementById("up-or-down");
		globalThis.productCodeSet.clear();
		setCardHeaderTitle();
		productCodeSetInit(); 
		UpDown.hidden = ( getOrderNumber() || !orderHasProducts() ) ? true:false;	
	}
	
	
	
	/*
	*		
	*	Set Up Main Menu Options
	*	
	*/
	function setUpMainMenuOptions()
	{	
		// options
		const new_order 		= document.getElementById('new');
		const current 			= document.getElementById('current');
		const productsInOrder 	= document.getElementById('productsInOrder');
		const activities 		= document.getElementById('activities');
		const UpDown 			= document.getElementById("up-or-down");
		const send 				= document.getElementById('send');
		
		// status
		const orderCreated 		= itemExists('order');
		const orderAlreadySent 	= getOrderNumber();
		
		// conditions
		// -----------
		
		// handle 'products in order' option
		if ( orderAlreadySent || !orderCreated || !orderHasProducts() ) 
		{	
			productsInOrder.dataset.disabled = 'true';
			productsInOrder.classList.remove("text-white");  
			productsInOrder.classList.add("text-warning");  
		}
		
		// handle 'current' option
		if ( orderAlreadySent || !orderCreated ) 
		{	
			current.dataset.disabled = 'true';
			current.classList.remove("text-white");
			current.classList.add("text-warning");  
		}
		
		
		// handle 'send' option
		if ( orderAlreadySent || !orderCreated  || !orderHasProducts() ) 
		{	
			send.dataset.disabled = 'true';
			send.classList.remove("text-white");
			send.classList.add("text-warning");  
			UpDown.classList.remove("fa-thumbs-up");  
			UpDown.classList.add("fa-thumbs-down"); 
		}
		
	}

	
	
	/*
	*
	*	initialize the global 'product Code Set' with info from
	*	LocalStorage, if any
	*
	*/
	function productCodeSetInit(p=null)
	{
		
		
		if(p) // p = products
		{	
			globalThis.productCodeSet.clear();
			if(p.length > 0)
			{
				for (let i = 0; i < p.length; i++) 
				{	
					globalThis.productCodeSet.add(p[i].id);
				}
				return true;
			}	
		}
		
		
		if( ! itemExists('order') ) return false;
		
		const order = get_Local_Storage_Item('order');
		
		const products = order.products;
		
		globalThis.productCodeSet.clear();
		
		if( products.length > 0 )
		{	
			for (let i = 0; i < products.length; i++) 
			{	
				globalThis.productCodeSet.add(products[i].code);
			}
		}
		
		return true;
	}
	
	
	/*
	*		
	*	Handle Device Change
	*	
	*/
	function setCardHeaderTitle(txt="Nuevo Pedido") 
	{
		const general_info_header_text			= document.getElementById('general-info-header-text');
		const products_selection_header_text 	= document.getElementById('products-selection-header-text');
		const qty_uom_header_text 				= document.getElementById('qty-uom-header-text');
		const products_in_order_header_text 	= document.getElementById('products-in-order-header-text');
		
		// Define a media query for mobile devices (e.g., max-width of 768px)
		const mediaQuery = window.matchMedia('(max-width: 768px)');

		function handleDeviceChange(e) 
		{
			if (e.matches) {
				// Viewport is mobile size (768px or less)
				general_info_header_text.textContent = txt + " (M)";
			} else {
				general_info_header_text.textContent = txt + " (D)";
				/* Viewport is desktop size (more than 768px)*/
			}
		}

		// Add a listener to update the value if the screen size changes
		mediaQuery.addEventListener("change", handleDeviceChange);

		// Call the handler initially to set the value on load
		handleDeviceChange(mediaQuery);
	}
	

	
	document.querySelector('#delivery_date').addEventListener('change', (event) => 
	{
		let customer_code  = document.getElementById('customers');
		const selectedDate = event.target.value; // Get the date in YYYY-MM-DD format
		customer_code.disabled = false;
	});


	document.getElementById('close_products_in_order')?.addEventListener('click', function()
	{	
		const products_in_order = document.getElementById('products_added_div');
		products_in_order.style.display = 'none';
	});

	
	/*
	*	To close the activities Div	
	*/
	document.getElementById('close_resources')?.addEventListener('click', function()
	{	
		const resources = document.getElementById('resources_div');
		resources.style.display = 'none';
	});
	
	
	/*
	*	To close the activities Div	
	*/
	document.getElementById('close_resources_products')?.addEventListener('click', function()
	{	
		const resources = document.getElementById('local_products_list_div');
		resources.style.display = 'none';
	});


	
	
	/*
	*	To close the activities Div	
	*/
	document.getElementById('close_resources_customers')?.addEventListener('click', function()
	{	
		const resources = document.getElementById('local_customers_list_div');
		resources.style.display = 'none';
	});
	

	
	
	/*
	*	To close the activities Div	
	*/
	document.getElementById('close_resources_uoms')?.addEventListener('click', function()
	{	
		const resources = document.getElementById('local_uoms_list_div');
		resources.style.display = 'none';
	});





	/*
	*	To close the activities Div	
	*/
	document.getElementById('close_activities')?.addEventListener('click', function()
	{	
		const activity = document.getElementById('activity_div');
		activity.style.display = 'none';
	});
	
	
	/*
	*	To show the activities Div	
	*/
	document.getElementById('activities')?.addEventListener('click', function()
	{	
		const activity = document.getElementById('activity_div');
		activity.style.display = 'block';
	});
	
	
	/*
	*	To close the order_form  Div	- DOES'NT WORK 
	*/
	document.getElementById('close_order')?.addEventListener('click', function()
	{	
		const order_form = document.getElementById('order_form_div');
		console.log("Check for null",document.getElementById('order_form_div'));
		if (order_form) 
		{
			console.log("clicked", order_form.style.display, order_form);
			order_form.style.setProperty('display', 'none', 'important');
			// order_form.style.display = 'none';
		} else console.error("Element #order_form_div not found");
	});
	
	
	/*
	*	To show the order_form  Div	
	*/
	document.getElementById('order_form_div')?.addEventListener('click', function()
	{	
		const order_form = document.getElementById('order_form_div');
		order_form.style.display = 'block';
	});
	
	
	
	/*
	*		
	*	Create a New Order	
	*	
	*/
	document.getElementById('new')?.addEventListener('click', function()
	{	
		document.getElementById("delivery_date").style.display = 'block';	// show the 'delivery_date'
		document.getElementById("customers").disabled = false;	// enable customer input	
		const orderAlreadySent 	= getOrderNumber();
		const orderCreated 		= itemExists('order');
		const orderHasProducts 	= (getTotalProducts() > 0) ? true:false;
		
		if ( orderCreated && orderHasProducts && !orderAlreadySent ) 
		{
			const r = confirm("Hay un Pedido en proceso, con " + getTotalProducts() + " Productos incluidos. \nestá seguro que desea reemplazarlo con uno nuevo. \n\nPor favor confirme.");
			if( !r ) return false;
		}
		
		set_Local_Storage_Item(keyName='order', orderTemplate());
		
		const order_status 		= document.getElementById("order_status");
		const order_date 		= document.getElementById("order_date");
		const created_by 		= document.getElementById("created_by");
		const order 			= get_Local_Storage_Item(keyName='order');
		order_status.innerHTML 	= order.status_name;
		order_date.innerHTML 	= order.created_at;
		created_by.innerHTML 	= order.created_by_code;
		
		initialize();
		disableInput();
		showResultMsg("Por favor ingrese la fecha estimada de entrega para iniciar: ", true);
		
		document.getElementById("order_form_div").style.display = 'block';	// show the 'new order' form
		document.getElementById("order_main_div").style.display = 'none';	// hide the main menu
		document.getElementById("footer_menu").style.display 	= 'none';	// hide the 'footer_menu'

    });
		
	
	
	/*
	*		
	*	Continue working on the 'Current Order'.	
	*	
	*/
	document.getElementById('current')?.addEventListener('click', function()
	{	
		const customers = document.getElementById('customers');
		const products  = document.getElementById('products');
		
		const update_order_btn	  = document.getElementById('update_order_btn');
		const order_form_div 	  = document.getElementById('order_form_div');
		const currentOptionButton = document.getElementById('current');
		const order_main_div	  = document.getElementById('order_main_div');
		const footer_menu 		  = document.getElementById('footer_menu');

		const optionDisabled 	= (currentOptionButton.dataset.disabled == 'true') ? true:false;
		const orderCreated 		= itemExists('order') ? true:false;
		const orderAlreadySent 	= getOrderNumber() ? true:false;
		
		if ( optionDisabled )
		{	
			alert("Opciòn no habilitada, consulte (Actividad).");  
			return false;
		}
		
				
		if ( !orderCreated )
		{	
			alert("No hay un Pedido en proceso con el cual continuar. \n\nInicie uno nuevo (Iniciar), o consulte existentes en: (Actividad).");  
			return false;
		}
		

		if ( orderAlreadySent )
		{	
			alert("El Pedido actualmente registrado, ha sido previamente enviado. \n\nInicie uno nuevo (Iniciar), o consulte (Actividad).");  
			return false;
		}
		
		
		let order = get_Local_Storage_Item('order');
		if( !order ) 
		{
			alert("Error al recuperar el Pedido desde el almacenamiento local. \n\nPor favor intente iniciar un nuevo Pedido. \n\nSi el error persiste, consulte (Actividad).");
			return false;
		}

		currentOptionButton.dataset.disabled = 'false';
		currentOptionButton.classList.remove("text-warning"); 
		currentOptionButton.classList.add("text-white");  
			
		const orderHasProducts = order.products.length  > 0 ? true:false;
		const customerSelected = order.customer_code !== '' ? true:false;
		setCardHeaderTitle("Continuar Pedido.");
		let order_status	= document.getElementById('order_status');
		let order_date 		= document.getElementById('order_date');
		let created_by		= document.getElementById('created_by');
		let delivery_date 	= document.getElementById('delivery_date');
		let customer_code 	= document.getElementById('customers');
		let product_code  	= document.getElementById('products');
		let qty  			= document.getElementById('qty');
		let uom  			= document.getElementById('uom');
		const product 		= order.products.at(-1); //  Last Product in the Order
		
		// update form fields with info from the order stored in LocalStorage		
		order_status.textContent  	= order.status_name;
		order_date.textContent  	= order.created_at;
		created_by.textContent		= order.created_by_code + ' - ' + order.created_by_name;
		delivery_date.value 		= order.delivery_date;
		customer_code.value			= order.customer_code;
		
		// check if the order has products already included
		if( product )
		{	
			product_code.value	= product.code;
			qty.value			= product.qty;
			uom.value			= product.uom_code;
		}
		
		if( customerSelected ) products.disabled = false;
		let msg = customerSelected ? "Continùe ingresando Productos/Cantidades. ": "Seleccione un Cliente. " + order.products.length + " Productos en el Pedido, Continùe ... ";
		showResultMsg(msg, true);
		
		customers.disabled = ( customerSelected ) ? true:false;
		update_order_btn.disabled = true;
		document.getElementById('products').focus();
		order_form_div.style.display = 'inline-block';	 // show the 'new order' form
		order_main_div.style.display = 'none';			 // hide the main menu 
		footer_menu.style.display    = 'inline-block';	 // show the 'footer_menu'
		return true;
    });	
	
	
	
	
	/*
	*
	*	Creates and Shows a table containing all Products in the Order, 
	*	data from localStorage ('order')
	*
	*/
	function showProductsInOrder(showTotal=false)
	{													 
		const productsInOrder = document.getElementById('productsInOrder');
		const footer_menu = document.getElementById('footer_menu');
		const option_disabled = (productsInOrder.dataset.disabled == 'true') ? true:false;
		/*
		if( option_disabled ) 
		{
			alert("1 - No hay Pedido activo disponible que mostrar " + option_disabled);
			return false;
		}
		*/
		removeRowsByClass();
		clearTableBody() ;
		
		const order = get_Local_Storage_Item('order');
		const products = order.products;
		let total_amount = 0 ;
		
		for (let i = 0; i < products.length; i++) 
		{ 
		  total_amount = total_amount +  ( parseFloat(products[i].qty) * parseFloat(products[i].price) );
		  add_selected_product_row(products[i].code, products[i].name, products[i].qty, products[i].uom_code, products[i].price, total_amount, showTotal );
		}
		
		footer_menu.style.display = 'inline-block';
		return true;
	}
	
	
	function removeRowsByClass() 
	{  
		const rows = document.querySelectorAll(`.${'total_row'}`);
		
		rows.forEach(row => 
		{
			row.remove();
		});
	}


	/*
	*
	*	load all local Orders, 
	*	stored in localStorage ('saved')
	*
	*/
	function getLocalOrders()
	{
		if( ! itemExists('saved') ) return false;
		const orders = get_Local_Storage_Item('saved');
		return orders;
	}
	
	/*
	*
	*	set local Orders, 
	*	stored them in localStorage ('saved')
	*
	*/
	function setLocalOrders(orders)
	{
		if( !orders ) return false;
		set_Local_Storage_Item(keyName='saved', orders);
		return orders;
	}
	
	
	/*
	*
	*	Creates a table containing all local Orders, 
	*	stored in localStorage ('saved')
	*
	*/
	function showLocalOrders()
	{
		if( ! itemExists('saved') ) return false;
		const orders = getLocalOrders();
		clearLocalOrdersTableBody();
		
		for (let i = 0; i < orders.length; i++) 
		{ 
			let orderObj = orders[i].orderObj;
			let yymmdd = orderObj.created_at;
			const date = yymmdd.split('/');
			const dd = date[2];
			const mm = date[1];
			const yy = date[0];
			const order_date = dd + '-' + mm + '-' + yy;
			
			load_local_orders_table( orders[i].orderNumber, order_date );
		}
		
		return true;
	}
	
	
	
	/*
	*
	*	Creates a table containing all remote Orders, 
	*	for the current user.
	*
	*/
	async function showRemoteOrders()
	{
		try 
		{
			const current_user = document.getElementById("huser_code").value;
			const api_url = 'http://backend-api.local/public/api/orders_numbers/' + current_user
			const data = await fetchServer(api_url);
			
			if( !data) return false;
			const orders = data.order_numbers;
			clearRemoteOrdersTableBody();				
			
			for (let i = 0; i < orders.length; i++) 
			{ 	
				const order_number = orders[i].order_number;
				const yymmdd = orders[i].created_at;
				const date_time = yymmdd.split(' ');
				const d = date_time[0];
				const t = date_time[1];
				
				const date = d.split('-');
				const dd = date[2];
				const mm = date[1];
				const yy = date[0];
				
				const time = t.split(':');
				const hh = time[0];
				const mn = time[1];
				const order_date = dd + '-' + mm + '-' + yy + ' ' + hh + ':' + mn ;
								
				load_remote_orders_table( order_number, order_date );
				
			}
			
			return true;
		} 
		catch (error) 
		{
			console.error('Failed to fetch user:', error);
		}
	}
	
	
	/*
	*		
	*	simple date formatting 
	*	
	*/
	function formatDate(dt)
	{
		// Get month name
	  const monthNames = ["Ene", "Feb", "Mar", "Abr", "May", "Jun",
						  "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];
	  
		const date_time = dt.split(' ');
		const d = date_time[0];
		const t = date_time[1];
		
		const date = d.split('-');
		const dd = date[2];
		const mm = date[1];
		const yy = date[0];
		
		const time = t.split(':');
		const hh = time[0];
		const mn = time[1];
		const month = monthNames[Number(mm)-1];
		const new_date = dd + '-' + month + '-' + yy + ' ' + hh + ':' + mn ;
		
		return new_date;
	}
	
	
	
	/*
	*		
	*	get the order object 
	*	
	*/
	function getOrderObj(order_number)
	{	
		const orders =getLocalOrders();
		
		for (let i = 0; i < orders.length; i++) 
		{ 
			if( orders[i].orderNumber == order_number )
			{ 	
				return orders[i];
			}
		}
		
		console.log("*** order NOT found:", order_number);
		return false;
	}
	
	
	/*
	*		
	*	delete a local order object 
	*	
	*/
	function deleteLocalOrder(order_number)
	{	
		const orders = getLocalOrders();
		const newOrders = [];
		
		if( !orders || !order_number ) return false;
		const r = confirm("Por favor confirme que desea eliminar el Pedido " + order_number + " del àrea de almacenamiento local.");
		if( !r ) return false;
		
		for (let i = 0; i < orders.length; i++) 
		{ 
			if( orders[i].orderNumber == order_number ) continue;
			
			newOrders.push(orders[i]);
		}
		
		setLocalOrders(newOrders);
		showLocalOrders();
		showRemoteOrders();
		return true;
	}
	
	
	
	/*
	*		
	*	called when user click the 'show' column in the local orders table.
	*	
	*/
	function show_order_item_from_local_order(order_number)
	{	
		const order = getOrderObj(order_number);
		createModalLocalContent(order);
	}
	
	
	
	
	/*
	*		
	*	called when user click the 'show' column in the remote orders table.
	*	
	*/
	async function show_order_item_from_remote_order(order_number)
	{	
		if( !order_number ) return false;
		const wait_icon = document.getElementById("wait_icon");
		
		wait_icon.style.display = 'block'; 
			const api_url = 'http://backend-api.local/public/api/order_short/' + order_number; 
			const data = await fetchServer(api_url);
		wait_icon.style.display = 'none';
		
		if( !data ) return false;
		
		createModalRemoteContent(data);
	}
	
	
	
	
	/*
	*		
	*	delete a local order.
	*	
	*/
	function delete_local_order(order_number)
	{	
		if( !order_number ) return false;
		const r = confirm("Por favor confirme que desea eliminar el Pedido " + order_number + " del àrea de almacenamiento local.");
		if( !r ) return false;
		
		const order = getOrderObj(order_number);
		createModalLocalContent(order);
	}
	
	
	
	/*
	*		
	*	Show the local stored Order products
	*	
	*/
	document.getElementById('showOrderTable')?.addEventListener('click', function()
	{
		showProductsInOrder(false);
		document.getElementById('products_added_div').style.display = 'block';
	});	




	
	/*
	*		
	*	Show the local stored Order products ||
	*	
	*/
	document.getElementById('productsInOrder')?.addEventListener('click', function(event)
	{	
		const header_msg		= document.getElementById('products-in-order-header-text');
		const productsInOrder 	= document.getElementById('productsInOrder');
		const disabled 		 	= ( productsInOrder.dataset.disabled == 'true' ) ? true:false ;
		
		if(disabled)
		{
			alert("No hay un Pedido activo con inf. que mostrar.");
			return false;
		}
		
		header_msg.textContent = "Productos: " + getTotalProducts();
		showProductsInOrder(false);
		document.getElementById('products_added_div').style.display = 'block';
		return true;
	});	
	
	
	
	/*
	*		
	*	Send Order to Server	
	*	
	*/
	document.getElementById('send')?.addEventListener('click', function()
	{	
		const UpDown 			= document.getElementById("up-or-down");
		const sendOptionButton 	= document.getElementById('send');
		const orderCreated 		= itemExists('order');
		const orderAlreadySent 	= getOrderNumber();
		const disabled 			= ( sendOptionButton.dataset.disabled == 'true' ) ? true:false ;
		
		if(disabled)
		{
			alert("No hay un Pedido iniciado esperando envío.");
			return false;
		}
		
		sendOptionButton.classList.remove("btn-warning"); 
		/*
		let ok = confirm("Esta completamente seguro que desea 'Enviar' el Pedido para su Proceso.");
		if( !ok ) return false;
		*/
		submitForm();
		
		return true;
    });
		
	
	
	
	
		
	// ---------------------- F O R M   A C T I O N S --------------------------
	// Function to show the loading indicator
	function showLoader() {
		document.getElementById('loadingIndicator').style.display = 'block';
		// If using an overlay:
		// document.querySelector('.overlay').style.display = 'block';
	}

	// Function to hide the loading indicator
	function hideLoader() {
		document.getElementById('loadingIndicator').style.display = 'none';
		// If using an overlay:
		// document.querySelector('.overlay').style.display = 'none';
	}
	
	/*
	*		
	*	Set Order's delivery date
	*	
	*/
	document.getElementById('delivery_date')?.addEventListener('change', function(e) 
    {   
		const selectedValue = this.value;
		const customers = document.getElementById('customers');
		const products  = document.getElementById('products');
		let hidden_delivery_date = document.getElementById('hdelivery_date');
		        
		let order = get_Local_Storage_Item('order');
		const orderHasProducts = order.products.length  > 0 ? true:false;
		const customerSelected = order.customer_code !== '' ? true:false;
		order.delivery_date = selectedValue ;
		set_Local_Storage_Item(keyName='order', order);
		hidden_delivery_date = selectedValue;
		customers.disabled = customerSelected ? true:false;
		return true;
    });
	
	
	
	/*
	*		
	*	Handle Customer Selected
	*	
	*/
	function customer_selected(dd)
	{
		const customers = document.getElementById('customers');
		const products  = document.getElementById('products');
				
		showResultMsg("Ciclo de Selecciòn de Productos/Cant/Medida ", false);
		
		products.disabled = false;
		
		products.focus();
		const customer_code = customers.value;
		const customer_name = customers.options[customers.selectedIndex].text;
		customers.disabled = true;

		// Update the Order with customer selected
		let order = get_Local_Storage_Item('order');
		order.customer_code		= customer_code;
		order.customer_name		= customer_name;
		set_Local_Storage_Item('order', order);

		return true;
	}
	
	
	/*
	*	to prevent user to select a product before selecting a customer
	*/
	function disableInput()
	{	
		// Disable Input 
		document.getElementById('products').disabled = true;
		document.getElementById('qty').disabled = true;
		document.getElementById('uom').disabled = true;
		document.getElementById('update_order_btn').disabled = true;
	}
	
	
	/*
	*	to enable user to select a product after selecting a customer
	*/
	function enableInput() 
	{	
		// Enable Input
		document.getElementById('products').disabled = false;
		document.getElementById('qty').disabled = false;
		document.getElementById('uom').disabled = false;
		document.getElementById('update_order_btn').disabled = false;
	}
	
	
	
	/*
	*		
	*	Handle Product Selected
	*	
	*/	
	function product_selected(event)
	{	
		const products 		= document.getElementById('products');
		const qty 			= document.getElementById('qty');
		const uom 			= document.getElementById('uom');
		const update_order  = document.getElementById('update_order_btn');
		const product_code  = products.value;
		const product_name	= products.options[products.selectedIndex].text;
		
		// check duplicates 
		if( isDuplicated(product_code) )
		{	
			// Disable Input 
			console.log("Producto previamente seleccionado:", product_code, "set:", globalThis.productCodeSet);
			showResultMsg("Previamente seleccionado: " + product_name, true);
			alert("Producto duplicado: " + product_name + ", previamente incluido, reintente !");
			update_order.disabled = true;
			qty.disabled = true;
			uom.disabled = true;
			return false;
		}
		else
		{
			update_order.disabled = false;
			qty.disabled = false;
			uom.disabled = false;
			qty.focus();
			return true;
		}
	}
	
	

	
	/*
	*		
	*	Qty updated	
	*	------ --- -----
	*/
	document.getElementById('qty')?.addEventListener('change', function()
	{
        // document.getElementById('uom').focus();
    });
	
	
	
	/*
	*		
	*	Check for duplicated products in the Order using a 'Set'	
	*	--------------------------------------------------------
	*/
	function isDuplicated(product_code) 
	{	
		return globalThis.productCodeSet.has(product_code);
	}
	
	/*
	*		
	*	show a Msg in the 'result_text' field of the add product view.	
	*	--------------------------------------------------------------
	*/
	function showResultMsg(msg, error_flag) 
	{
		let result_msg	= document.getElementById('result_text');
		if(error_flag) 
			$('#result_text').removeClass('text-primary').addClass('text-danger');
		else
			$('#result_text').removeClass('text-danger').addClass('text-primary');
		
		result_msg.textContent = msg;
	}
	
	
	/*
	*	A product has been selected to be included in the Order
	*	Update the Order with it.	
	*	------ --- ----- ---- --
	*/
	document.getElementById('update_order_btn')?.addEventListener('click', function()
	{
		const products 		= document.getElementById('products');
		const product_code  = products.value;
		
		/* check duplicates */
		if( isDuplicated(product_code) )
		{	console.log("Producto: " + product_code + ", ya ha sido incluido set", globalThis.productCodeSet);
			showResultMsg("Producto: " + product_code + ", ya ha sido incluido, reintente !", true);
			return false;
		};
		
		const customers 		= document.getElementById('customers');
		const uoms 				= document.getElementById('uom');
		const order_date 		= document.getElementById('order_date');
		const delivery_date_e 	= document.getElementById('delivery_date');
		const created_by_code_e = document.getElementById('huser_code');
		const created_by_name_e = document.getElementById('huser_name');
		
		const product_name		= products.options[products.selectedIndex].text;
		const customer_code		= customers.value;
		const customer_name		= customers.options[customers.selectedIndex].text;
		const uom_code  		= uoms.value;
		const uom_name			= uoms.options[uoms.selectedIndex].text;
		
		const created_at		= order_date.textContent;
		const delivery_date		= delivery_date_e.value;
		const created_by_code	= created_by_code_e.value;
		const created_by_name	= created_by_name_e.value;
		const selectedOption 	= products.selectedOptions[0];
		const qty				= $('#qty').val();
		let stock;
		let price;
				
		if( customer_code == '' || product_code == '' || qty == 0 || uom_code  == '' )
		{
			let msg = 'Inf. omitida: ';
			if(customer_code == '') msg += 'Cliente ?, '	;
			if(product_code == '') 	msg += 'Producto ?, '	;
			if(qty == 0) 			msg += 'Cant. ?, '		;
			if(uom_code == '') 		msg += 'Medida ?'		;
			console.log("-- required fields missing", 'customer:', customer_code, 'product:', product_code, 'qty:', qty, 'uom:', uom_code);
			showResultMsg(msg, true);
			return false;
		};
				
		if (selectedOption) {
		  // Access the data attributes using the dataset property
		  stock = parseFloat(selectedOption.dataset.stock);
		  price = parseFloat(selectedOption.dataset.price);
		}
		
		let order = get_Local_Storage_Item('order');
		
		order.status_code 		= 'U';	// Updated
		order.status_name		= "En Proceso"
		order.created_at 		= created_at;
		order.created_by_code 	= created_by_code;
		order.created_by_name	= created_by_name;
		order.delivery_date		= delivery_date;
		order.customer_code		= customer_code;
		order.customer_name		= customer_name;
				
		let product = 
		{
			id			: product_code,
			code		: product_code,
			name		: product_name,
			qty			: parseFloat(qty),
			uom_code	: uom_code,
			uom_name	: uom_name,
			stock		: stock,
			price		: parseFloat(price),
		};
		
		
		order.products.push(product); 
		saveOrder(order, product_code, product_name) ;
		enableInput();
		
		document.getElementById('products').focus();
		document.getElementById('current').disabled = false;
		document.getElementById('productsInOrder').disabled = false;
		return true;
	});
	



	/*
	*	Save the Order in localStorage, after a product has been included in it.
	*/
	function saveOrder(order, product_code, product_name) 
	{
		header_msg	= document.getElementById('products-in-order-header-text');
		set_Local_Storage_Item('order', order);
		addToGlobalSet(product_code);
		showResultMsg("Producto: " + product_name + ", incluido !", false);
		header_msg.textContent = "Productos: " + getTotalProducts();
		showProductsInOrder(false);
		document.getElementById('products_added_div').style.display = 'block'; 
		document.getElementById('footer_menu').style.display = 'block';  
	}
	
	
	
	
	/*
	*
	*	delete an item from the order
	*	in LocalStorage, if any
	*
	*/
	function delete_item_from_order(id)
	{	
		const orderAlreadySent = getOrderNumber();
		
		if( !itemExists('order') || orderAlreadySent )
		{
			if( orderAlreadySent ) 		{alert("Pedido completado/enviado"); return false;}
			if( !itemExists('order') ) 	{alert("No hay Pedido en proceso");  return false;}
		}
		
		const order = get_Local_Storage_Item('order');
		const updated_products = order.products.filter(item => item.code !== id);

		if( (order.products.length) <= (updated_products.length) )
		{	
			console.log('Error, check: order.products.length', order.products.length, "updated_products.length", updated_products.length);
			return false;
		}

		order.products = updated_products;
		
		productCodeSetInit(updated_products);
		
		if( set_Local_Storage_Item('order', order) ) 
		{
			showProductsInOrder(false);
		}
		return true;
	}
	
	
	
	/*
	*
	*	load table with local orders in localstorage
	*
	*/
	function load_local_orders_table(order_number, order_date)
	{
		const orders = get_Local_Storage_Item('saved');
		if( !orders ) return false;
		const table = document.getElementById("orders_in_localstorage_table");
		const specificTbody = document.getElementById('a_tableBody');
		const rowCount = table.rows.length;
		const row = specificTbody.insertRow(0);
		let i=0;
		let pid=0;
		row.className = "data_row";
		pid++;
		
		// order 
		let order_column = row.insertCell(i);
		let order = document.createElement("span");
		order_column.setAttribute('class', "text-center bold small");
		order.id     	 =  order_number;
		order.innerHTML  =  order_number;
		order.setAttribute('class', "small text-center small");
		order_column.appendChild(order);
		
		// date 
		i++;
		let date_column = row.insertCell(i);
		let date = document.createElement("span");
		date_column.setAttribute('class', "text-center small");
		date.id     	=  "date_"  + pid;
		date.innerHTML  =  order_date;
		date.setAttribute('class', "small text-center small");
		date_column.appendChild(date);
	
		// Show order row 
		i++;
		let show_order_Column 		= row.insertCell(i);
		let show_orderItem  		= document.createElement("span");
		
		show_order_Column.setAttribute('class', "text-center");
		show_orderItem.setAttribute('class', "fa fa-file-text text-primary text-center show_order");
		show_orderItem.setAttribute( 'data-toggle', "modal");
		show_orderItem.setAttribute( 'data-target', "#myModal");
		show_orderItem.id   = "show_order_"  + pid;
		show_orderItem.name = "show_order_"  + pid;
		show_orderItem.setAttribute('title', 'Eliminar este renglón');
		show_orderItem.onclick = function() {show_order_item_from_local_order(order_number);}
		show_order_Column.appendChild(show_orderItem);
		
		// Delete row 
		i++;
		let delete_Column 		= row.insertCell(i);
		let deleteItem  		= document.createElement("span");
		
		delete_Column.setAttribute('class', "text-center");
		deleteItem.setAttribute('class', "fa fa-trash text-danger text-center show");
		deleteItem.id   = "delete_"  + pid;
		deleteItem.name = "delete_"  + pid;
		deleteItem.setAttribute('title', 'Mostrar');
		deleteItem.onclick = function() {deleteLocalOrder(order_number);} // pending to set the method
		delete_Column.appendChild(deleteItem);
	}
	
	
	
	/*
	*
	*	load table with remote orders from server
	*
	*/
	function load_remote_orders_table(order_number, order_date)
	{
		const table = document.getElementById("orders_at_server_table");
		const specificTbody = document.getElementById('r_tableBody');
		const rowCount = table.rows.length;
		const row = specificTbody.insertRow(0);
		let i=0;
		let pid=0;
		row.className = "data_row";
		pid++;
		
		// order 
		let order_column = row.insertCell(i);
		let order = document.createElement("span");
		order_column.setAttribute('class', "text-center bold small");
		order.id     	 =  order_number;
		order.innerHTML  =  order_number;
		order.setAttribute('class', "small text-center small");
		order_column.appendChild(order);
		
		// date 
		i++;
		let date_column = row.insertCell(i);
		let date = document.createElement("span");
		date_column.setAttribute('class', "text-center small");
		date.id     	=  "date_"  + pid;
		date.innerHTML  =  order_date;
		date.setAttribute('class', "small text-center small");
		date_column.appendChild(date);
	
		// Show order row 
		i++;
		let show_order_Column 		= row.insertCell(i);
		let show_orderItem  		= document.createElement("span");
		
		show_order_Column.setAttribute('class', "text-center");
		show_orderItem.setAttribute('class', "fa fa-file-text text-primary text-center show_order");
		show_orderItem.setAttribute( 'data-toggle', "modal");
		show_orderItem.setAttribute( 'data-target', "#myModal");
		show_orderItem.id   = "show_order_"  + pid;
		show_orderItem.name = "show_order_"  + pid;
		show_orderItem.setAttribute('title', 'Mostrar este renglón');
		show_orderItem.onclick = function() {show_order_item_from_remote_order(order_number);}
		show_order_Column.appendChild(show_orderItem);
		
	}
	
	
	
	/*
	*
	*	add a row in the selected_products_table
	*
	*/
	function add_selected_product_row(pid, product_name, quantity, udm, product_price, total_amount, setTotalRow=false )
	{	
		const header_msg = document.getElementById('products-in-order-header-text');
		const table = document.getElementById("selected_products_table");
		const specificTbody = document.getElementById('tableBody');
		const rowCount = table.rows.length;
		const row = specificTbody.insertRow(0);
		let i=0;
		
		if( rowCount == getTotalProducts() ) row.className = "total_row"; else row.className = "data_row";
		row.id = 'index' + pid;
		
		// product 
		var product_column = row.insertCell(i);
		var product = document.createElement("span");
		product_column.setAttribute('class', "text-left w3-text-theme small");
		product.id     	 =  'product' + pid;
		product.innerHTML  =  product_name;
		product.setAttribute('class', "small text-center w3-text-theme small");
		product_column.appendChild(product);
		
		
		// qty 
		i++;
		var qty_column = row.insertCell(i);
		var qty = document.createElement("span");
		qty_column.setAttribute('class', "text-center w3-text-theme small");
		qty.id     	   =  'qty' + pid;
		qty.innerHTML  =  quantity;
		qty.setAttribute('class', "small text-center w3-text-theme small");
		qty_column.appendChild(qty);
		
		// uom
		i++;
		var uom_column = row.insertCell(i);
		var uom = document.createElement("span");
		uom_column.setAttribute('class', "text-center w3-text-theme small");
		uom.id     	   =  'uom' + pid;
		uom.innerHTML  =  udm;
		uom.setAttribute('class', "small text-center w3-text-theme small");
		uom_column.appendChild(uom);
		
		
		// price 
		i++;
		var price_column = row.insertCell(i);
		var price = document.createElement("span");
		price_column.setAttribute('class', "text-center w3-text-theme small");
		price.id     	 =  'price' + pid;
		price.innerHTML  =  formattedAmountUSD(product_price); 
		price.setAttribute('class', "small text-center w3-text-theme small");
		price_column.appendChild(price);
		
		
		// total 
		i++;
		var total_column = row.insertCell(i);
		var total = document.createElement("span");
		total_column.setAttribute('class', "text-center w3-text-theme small");
		total.id     	  =  'total' + pid;
		total.innerHTML  =  formattedAmountUSD(parseFloat(quantity) * parseFloat(product_price));
		total.setAttribute('class', "small-10 text-center w3-text-theme small");
		total_column.appendChild(total);
		
		
		
		// Delete row 
		i++;
		var delete_Column 		= row.insertCell(i);
		var deleteItem  		= document.createElement("span");
		
		delete_Column.setAttribute('class', "text-center");
		deleteItem.setAttribute('class', "fa fa-trash text-danger text-center delete");
		deleteItem.id   = "delete_"  + pid;
		deleteItem.name = "delete_"  + pid;
		deleteItem.setAttribute('title', 'Eliminar este renglón');
		deleteItem.onclick = function() {delete_item_from_order(pid);}
		delete_Column.appendChild(deleteItem);
		
		header_msg.textContent = "Productos: " + getTotalProducts();	
		//----------------------------------------------------------------------//
		
		if( row.className !== "data_row" )
		{
			const row = document.createElement("tr");
			row.className = "total_row";
			
			const total_cell = document.createElement("td");
			total_cell.setAttribute('class', "text-right small p-2 bold");
			total_cell.setAttribute('colspan', '4');
			total_cell.textContent = 'Total:';
			row.appendChild(total_cell);
			
			const total = document.createElement("td");
			total.setAttribute('class', "text-center small text-primary p-2 bold");
			total.textContent = formattedAmountUSD(total_amount);
			
			row.appendChild(total);
			table.appendChild(row);	
		}
	}
	
		
	
	/*
	*		
	*	Show a modal containing the local order info.
	*	
	*/
	function createModalLocalContent(order)
	{	
		const modal_header = document.getElementById("modal_header_title");
		const modal_body = document.getElementById("modal-body");
		const sdp = order.orderObj;
		let total_order = 0;
		
		
		// Step 1: Define your data
		modal_body.innerHTML = '';
		const products = order.orderObj.products;
		
		created_by = document.createElement("p");
		created_by.setAttribute('class', "small");
		created_by.textContent = 'Creado por: ' + sdp.created_by_code + ' - ' + sdp.created_by_name;
		document.getElementById("modal-body").appendChild(created_by);
		
		created_at = document.createElement("p");
		created_at.setAttribute('class', "small");
		created_at.textContent = 'Fecha Creaciòn: ' + sdp.created_at;
		document.getElementById("modal-body").appendChild(created_at);
		
		delivery_date = document.createElement("p");
		delivery_date.setAttribute('class', "small");
		delivery_date.textContent = 'Fecha Entrega: ' + sdp.delivery_date;
		document.getElementById("modal-body").appendChild(delivery_date);
		
		
		customer = document.createElement("p");
		customer.setAttribute('class', "small");
		customer.textContent = 'Cliente: ' + sdp.customer_name;
		document.getElementById("modal-body").appendChild(customer);
		
		
		// Step 2: Create a table element
		const table = document.createElement("table");
		table.setAttribute('class', "table table-bordered table-striped table-hover table-condensed text-center small p-2");
		table.border = "1"; // for visibility only

		// Step 3: Add headers
		const headers = ["Name", "Qty", "UDM", "Price"];
		const headerRow = document.createElement("tr");

		headers.forEach(text => 
		{
			const th = document.createElement("th");
			th.setAttribute('class', "text-center small bold p-2");
			th.textContent = text;
			headerRow.appendChild(th);
		});
		table.appendChild(headerRow);

		// Step 4: Add product rows
		for (let i = 0; i < products.length; i++) 
		{ 
			const row = document.createElement("tr");
			
			let p = products[i];
			total_order = total_order + parseFloat(p.price);
			
			const name_cell = document.createElement("td");
			name_cell.setAttribute('class', "text-left small p-2");
			name_cell.textContent = p.name;
			row.appendChild(name_cell);
			
			const qty_cell = document.createElement("td");
			qty_cell.setAttribute('class', "text-center small p-2");
			qty_cell.textContent = p.qty;
			row.appendChild(qty_cell);
			
			const uom_cell = document.createElement("td");
			uom_cell.setAttribute('class', "text-center small p-2");
			uom_cell.textContent = p.uom_code;
			row.appendChild(uom_cell);
			
			const price_cell = document.createElement("td");
			price_cell.setAttribute('class', "text-center small p-2");
			price_cell.textContent = parseFloat(p.price).toFixed(2);
			row.appendChild(price_cell);
			
			table.appendChild(row);
		}
		
		
		const row = document.createElement("tr");
		
		const total_cell = document.createElement("td");
		total_cell.setAttribute('class', "text-right small p-2 bold");
		total_cell.setAttribute('colspan', '3');
		total_cell.textContent = 'Total:';
		row.appendChild(total_cell);
		
		const total = document.createElement("td");
		total.setAttribute('class', "text-center small text-primary p-2 bold");
		total.textContent = formattedAmountUSD(total_order);
		
		row.appendChild(total);
		table.appendChild(row);	
		
		// Step 5: Insert the table into the DOM
		
		modal_header.innerHTML = 'Pedido: ' + sdp.order_number;
		document.getElementById("modal-body").appendChild(table);
	}
	
	
	
	
	/*
	*		
	*	Show a modal containing the remote order info.
	*	
	*/
	function createModalRemoteContent(order)
	{	
		const modal_header = document.getElementById("modal_header_title");
		const modal_body = document.getElementById("modal-body");
		const sdp 		= order['order'][0];
		const products 	= order['products'];
		let total_order = 0;
				
		
		// Step 1: Define your data
		modal_body.innerHTML = '';
		
		// const products = order.orderObj.products;
		st = document.createElement("p");
		st.setAttribute('class', "small");
		st.textContent = 'status: ' + sdp.status;
		document.getElementById("modal-body").appendChild(st);
		
		requestor = document.createElement("p");
		requestor.setAttribute('class', "small");
		requestor.textContent = 'Requerido por: ' + sdp.requestor + ' - ' + sdp.first_name + ' ' +  sdp.last_name;
		document.getElementById("modal-body").appendChild(requestor);
		
		customer = document.createElement("p");
		customer.setAttribute('class', "small");
		customer.textContent = 'Cliente: ' + sdp.customer_name + ' - ' + sdp.customer_location;
		document.getElementById("modal-body").appendChild(customer);
		
		customer_address = document.createElement("p");
		customer_address.setAttribute('class', "small");
		customer_address.textContent = 'Direcciòn Cliente: ' + sdp.customer_address;
		document.getElementById("modal-body").appendChild(customer_address);
		
		created_at = document.createElement("p");
		created_at.setAttribute('class', "small");
		created_at.textContent = 'Fecha Creaciòn: ' + formatDate(sdp.created_at.date);
		document.getElementById("modal-body").appendChild(created_at);
		
		delivery_date = document.createElement("p");
		delivery_date.setAttribute('class', "small");
		delivery_date.textContent = 'Fecha Entrega: ' + formatDate(sdp.delivery_date);
		document.getElementById("modal-body").appendChild(delivery_date);
		
		shipping_address = document.createElement("p");
		shipping_address.setAttribute('class', "small");
		shipping_address.textContent = 'Entregar a/en: ' + sdp.shipping_receptor + ' - ' + sdp.shipping_address;
		document.getElementById("modal-body").appendChild(shipping_address);
		
		
		// Step 2: Create a table element
		const table = document.createElement("table");
		table.setAttribute('class', "table table-bordered table-striped table-hover table-condensed text-center small p-2");
		table.border = "1"; // for visibility only

		// Step 3: Add headers
		const headers = ["Name", "Qty", "UDM", "Price"];
		const headerRow = document.createElement("tr");

		headers.forEach(text => 
		{
			const th = document.createElement("th");
			th.setAttribute('class', "text-center small bold p-2");
			th.textContent = text;
			headerRow.appendChild(th);
		});
		table.appendChild(headerRow);

		// Step 4: Add product rows
		for (let i = 0; i < order['products'].length; i++) 
		{ 	
			const row = document.createElement("tr");
			let p = products[i];
			total_order = total_order + parseFloat(p.price);
			
			const name_cell = document.createElement("td");
			name_cell.setAttribute('class', "text-left small p-2");
			name_cell.textContent = p.name;
			row.appendChild(name_cell);
			
			const qty_cell = document.createElement("td");
			qty_cell.setAttribute('class', "text-center small p-2");
			qty_cell.textContent = p.qty;
			row.appendChild(qty_cell);
			
			const uom_cell = document.createElement("td");
			uom_cell.setAttribute('class', "text-center small p-2");
			uom_cell.textContent = p.uom;
			row.appendChild(uom_cell);
			
			const price_cell = document.createElement("td");
			price_cell.setAttribute('class', "text-center small p-2");
			price_cell.textContent = parseFloat(p.price).toFixed(2);
			row.appendChild(price_cell);
			
			table.appendChild(row);
		}
		
		const row = document.createElement("tr");
		
		const total_cell = document.createElement("td");
		total_cell.setAttribute('class', "text-right small p-2 bold");
		total_cell.setAttribute('colspan', '3');
		total_cell.textContent = 'Total:';
		row.appendChild(total_cell);
		
		const total = document.createElement("td");
		total.setAttribute('class', "text-center small text-primary p-2 bold");
		total.textContent = formattedAmountUSD(total_order);
		
		row.appendChild(total);
		table.appendChild(row);	
			
		// Step 5: Insert the table into the DOM

		modal_header.innerHTML = 'Pedido: ' + sdp.order_number;
		document.getElementById("modal-body").appendChild(table);
	}
	
	
	/*
	*		
	*	function that generates any table given some data and headers.
	*	
	*	usage: createTable(data, ["Name", "Age", "Job"], "table-container");
	*
	*	https://www.freecodecamp.org/news/how-to-create-and-style-tables-with-vanilla-javascript/#:~:text=DOCTYPE%20html%3E%20%3C,rendering%20logic%20stays%20the%20same.
	*/
	function createTable(data, headers, containerId) 
	{
	  const table = document.createElement("table");

	  const headerRow = document.createElement("tr");
	  headers.forEach(text => {
		const th = document.createElement("th");
		th.textContent = text;
		headerRow.appendChild(th);
	  });
	  table.appendChild(headerRow);

	  data.forEach(item => {
		const row = document.createElement("tr");
		Object.values(item).forEach(value => {
		  const td = document.createElement("td");
		  td.textContent = value;
		  row.appendChild(td);
		});
		table.appendChild(row);
	  });

	  document.getElementById(containerId).appendChild(table);
	}
	
	
	
	/*
	*		
	*	Save sent 'order' in localStorage
	*	
	*/
	function saveOrderSent(order, orderNumber)
	{
		let savedOrdersInLocalStorage = get_Local_Storage_Item('saved');
		
		if( !savedOrdersInLocalStorage ) set_Local_Storage_Item('saved', {orderNumber:'', orderObj:''});
				
		let len = savedOrdersInLocalStorage?.length || 0;
				
		while (len > 4) 
		{	console.log("Max orders in localStorage reached, removing the oldest one. l:", len );
			savedOrdersInLocalStorage.shift(); // Remove the first (oldest) order
			len--;
		}
		
		const toSave = {orderNumber: orderNumber, orderObj: order};
		savedOrdersInLocalStorage.push(toSave);
		set_Local_Storage_Item('saved', savedOrdersInLocalStorage);
		return true;
	}
	
	
	
	/*
	*		
	*	Updates the localStored 'order' 
	*	
	*/
	function setOrderNumber(order_number, status_code, status_name)
	{
		if( order_number && status_code && status_name && itemExists('order') ) 
		{	
			let order = get_Local_Storage_Item('order');
			order.order_number 	= order_number;
			order.status_code 	= status_code;
			order.status_name 	= status_name;
			set_Local_Storage_Item('order', order);
			saveOrderSent(order, order_number);
			return true;
		}
		
		return false;
	}
	
	
	
	
	
	/*
	*		
	*	Submit the 'Product Order' form
	*	
	*/
	function submitForm()
	{
		const form = document.getElementById('product_order');
		const delivery_date = document.getElementById("delivery_date");
		const order_status = document.getElementById('order_status'); 
		const UpDown = document.getElementById("up-or-down"); 
		const formData = new FormData(form);
		const orderAlreadySent = getOrderNumber();
		
		if ( orderAlreadySent )
		{	
			showResultMsg("Pedido (" + orderAlreadySent + ") previamente enviado.", false);
			alert("Pedido (" + orderAlreadySent + ") previamente enviado.");  
			return false;
		}
		
		if (form) 
		{
			r = confirm("Por favor confirme el envío del Pedido.");
		
			if(r) 
			{
				showLoader(); // Display the message and icon
				const order = getFinalOrder(); // get_Local_Storage_Item('order');
				formData.append('order', JSON.stringify(order));
				
				fetch('/vendor/orders', 
				{
					method: 'POST',
					body: formData // The browser will automatically set the correct headers
				})
				.then(response => 
				{	
					if (!response.ok) 
					{	
						throw new Error('HTTP error! status: ' + response.status); 
					}
					
					return response.json();
				})
				.then(sdp => 
				{
					// Handle successful data - Order returned by the server
					hideLoader(); // Hide the message and icon once complete
					setOrderNumber( sdp.order_number, sdp.status_code, sdp.status_name );
					showResultMsg("Pedido enviado, numero asignado: " +  sdp.order_number, false);
					setCardHeaderTitle("Enviado: " +  sdp.order_number);
					order_status.textContent = '(' + sdp.status_code + ') ' + sdp.status_name;
					disableInput();
					showLocalOrders();
					showRemoteOrders();
					document.getElementById('activity_div').style.display = 'block';
					document.getElementById('products_added_div').style.display = 'none';
					delivery_date.disabled = true;
					UpDown.hidden = true;
					document.getElementById('footer_menu').style.display = 'block';
					setUpMainMenuOptions();
					return true;
				})
				.catch(error => 
				{
					console.error('There was a problem with the fetch operation:', error);
					showResultMsg("Error en el envìo del Pedido, " + error.message, true);
					return false;
				});
			}
			else
			{
				console.log("------ we are not going to submit the form ---------");
				return false;
			}
		}
		return false;
	}
	
	
	
	/*
	*
	*   GET Function - retrieves data from an specified URL. 
	*	 
	*	http://backend-api.local/public/api/orders_numbers/OT1234
	*   http://backend-api.local/public/api/order_short/SDP26002
	*/
	async function fetchServer(url) 
	{
	  loading_div = document.getElementById('loading_remote_orders_div');
	  loading_div.style.display = 'block';
	  console.log("fetch API on Server - loading data from:", url);
	  try 
		  {
			loading_div.style.display = 'block';
			
			const response = await fetch(url);

			if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
			
			const data = await response.json(); // Parse the JSON data from the response body
			loading_div.style.display = 'none';
			console.log("Server Response - data", data);
			return data;
		  } 
	  catch (error) 
		  {
			console.error('Error fetching data:', error);
			// You can re-throw the error if you want to handle it further up the chain
			throw error;
			return false;
		  }
	}
	
	
	
	/*
	*	We are here because the submit Button was clicked to add a product	
	*	to the order to avoid empty required fields.
	*
	*   there is an icon in the footer menu to Submit the form,
	*	when clicked 'submitForm()' is called to handle the process,
	*	so that, validateForm() will allways return false.
	*/
	function validateForm(event)    
	{	
		// Prevent the default form submission behavior
		event.preventDefault();
		const customers 		= document.getElementById('customers');	
		const products 			= document.getElementById('products');	
		const uoms 				= document.getElementById('uom');	
		const submitButton 		= document.getElementById('update_order_btn');
		const customer_code		= customers.value;
		const product_code  	= products.value;
		const uom_code  		= uoms.value
		const qty				= document.getElementById('qty').value;
		
		
		if( customer_code == '' || product_code == '' || qty == 0 || uom_code  == '' )
		{
			console.log("-- a required fields missing", 'customer:', customer_code, 'product:', product_code, 'qty:', qty, 'uom:', uom_code);
			return false;
		};
		
		submitButton.disabled = true; //
		return false;
		
	}
	
	
	
	// ----------- FOR TESTING API ---------------------------------
	// const form = document.getElementById('userForm');
	// const responseDiv = document.getElementById('responseMessage');
	document.getElementById('userForm')?.addEventListener('change', async function(event)
	{
		// 1. Prevent the default browser form submission
		event.preventDefault();
		console.log("userForm submited");
		return false;
		
		// 2. Collect the form data
		const formData = new FormData(form);

		// 3. Send the data using the fetch API --  http://backend-api.local/public/products
		try {
			const response = await fetch('/api/submit-endpoint', {
				method: 'POST',
				body: formData,
			});

			if (response.ok) {
				const result = await response.json();
				// responseDiv.textContent = 'Success: ' + result.message;
			} else {
				// responseDiv.textContent = 'Error: ' + response.statusText;
			}
		} catch (error) {
			console.error('Submission error:', error);
			// responseDiv.textContent = 'Submission failed.';
		}
	});
	
	
	
	
	
	/*
	*
	*   GET Function
	*  	This function retrieves data from a specified URL. 
	*	The fetch method defaults to GET, so the method does not need to be specified in the options object. 
	*	
	*/
	async function getData(url) {
	  try {
		const response = await fetch(url);

		// Check if the response status is OK (status in the 200-299 range)
		if (!response.ok) {
		  throw new Error(`HTTP error! Status: ${response.status}`);
		}

		const data = await response.json(); // Parse the JSON data from the response body
		console.log('GET Success:', data);
		return data;
	  } catch (error) {
		console.error('Error fetching data:', error);
		// You can re-throw the error if you want to handle it further up the chain
		throw error;
	  }
	}

	// Example Usage:
	// getData('https://jsonplaceholder.typicode.com/posts/1');
	
	
	
	
	/*
	*
	*   POST Function
	*	This function sends data to a specified URL using the POST method. 
	*	It requires an options object to specify the method, body, and headers. 
	*	
	*/
	async function postData(url, dataToSend) 
	{
		try 
		{
			const response = await fetch(url, 
			{
				method: 'POST', // Specify the method
				
				headers: 
				{
					'Content-Type': 'application/json', // Inform the server the body is JSON
				},
				
				body: JSON.stringify(dataToSend), // Convert the JavaScript object to a JSON string
			});

			// Check if the response status is OK (e.g., 201 Created or 200 OK)
			if (!response.ok) 
			{
				throw new Error(`HTTP error! Status: ${response.status}`);
			}

			const data = await response.json(); // Parse the JSON response from the server
			console.log('POST Success:', data);
			return data;
		} 
		catch (error) 
		{
			console.error('Error posting data:', error);
			// You can re-throw the error if you want to handle it further up the chain
			throw error;
		}
	}

	// Example Usage:
	/*
	const newData = {
	  title: 'foo',
	  body: 'bar',
	  userId: 1,
	};
	postData('https://jsonplaceholder.typicode.com/posts', newData);
	*/


	
	// -----------------------------------------------------------------------------
	/*
	*	return a 'Resource' from server o localSorage
	*/
	async function downloadResource( resource=null, fromServer=false )
	{
		let data = null;

		if( ! resource ) return false;

		if( fromServer )
		{
			data = await fechResource( resource );
		}
				
		data = await getResource(resource);
		
		if( ! data ) return false;
		
		return data
	}


	/*
	*	call fetch and return a Resource
	*/
	async function fechResource( resource=null )
	{	
		const api_url = 'http://backend-api.local/public/api/' + resource + '_short'; 

		if( ! resource ) return false;
		
		resourceData = await fetchServer(api_url); 
		
		if( ! resourceData ) return false;
		saveResource( resource, resourceData );
		return resourceData;
	}


	/*
	*	store a 'Resource' in localStorage
	*/
	async function saveResource( resource=null, resourceData=null )
	{	
		if( !resource ||  !resourceData) return false;
		
		// Create a new Map instance
		const resourceMap = new Map();

		// Loop through the data to dynamically populate the map
		for (const dataEntry of resourceData) 
		{
			// 1. Use a variable as the key (e.g., the user id)
			const keyVariable = dataEntry.id;
						
			// 2. Use an object as the value (e.g., the rest of the user data)
			const valueObject = 
			{
				id:		dataEntry.id,
				name: 	dataEntry.name,
			};
			
			// 3. Dynamically set the entry in the Map
			resourceMap.set(keyVariable, valueObject);
		}
		
		// set
		const mapAsString = Array.from(resourceMap.entries());
		result = set_Local_Storage_Item(resource, mapAsString);
		return result;
	}



	/*
	*	Responsible to store a 'Resource' in localStorage
	*/
	async function setResource( resource=null )
	{	
		if( ! resource ) return false;

		resourceData = await fechResource( resource );
		
		if( ! resourceData ) return false;
		
		// Create a new Map instance
		const resourceMap = new Map();
		
		// Loop through the data to dynamically populate the map
		for (const dataEntry of resourceData) 
		{
			// 1. Use a variable as the key (e.g., the user id)
			const keyVariable = dataEntry.id;
						
			// 2. Use an object as the value (e.g., the rest of the user data)
			const valueObject = 
			{
				id:		dataEntry.id,
				name: 	dataEntry.name,
			};
			
			// 3. Dynamically set the entry in the Map
			resourceMap.set(keyVariable, valueObject);
		}
		
		// set
		const mapAsString = Array.from(resourceMap.entries());
		set_Local_Storage_Item(resource, mapAsString);
		console.log("setResource - resource", resource, "stored in LS", mapAsString );
	}

	/*
	*	Responsible to get an stored 'Resource' from localStorage
	*	
	*/
	async function getResource(resource)
	{
		if ( !resource )  return false; 
		
		// Retrieve the string from localStorage
		const storedMapAsString = localStorage.getItem(resource);

		// Check if data exists before attempting to parse
		if ( !storedMapAsString ) return false; 
		
		// Parse the string back into an array of entries
		const mapAsArray = JSON.parse(storedMapAsString);
		
		// Convert the array back into a new Map object
		retrievedMap = new Map(mapAsArray);
		
		return retrievedMap ;
		 
	}



	// ---------------------- handle 'resources' code -------------------------------
	document.getElementById('resources')?.addEventListener('click', function()
	{	
		const productsLength 	= document.getElementById('resource_products_length');
		const customerLength 	= document.getElementById('resource_customers_length');
		const uomLength			= document.getElementById('resource_uom_length');
		const resources      	= document.getElementById('resources_div');
		
		productsLength.textContent = getResourceSize('products');
		customerLength.textContent = getResourceSize('customers');
		uomLength.textContent 	   = getResourceSize('uoms');
		resources.style.display = 'block';
	});


	document.getElementById('resource_products_download')?.addEventListener('click', async function()
	{	
		const from_server = true;
		const productsLength = document.getElementById('resource_products_length');
		// download products
		const retrievedMap = await downloadResource( 'products', from_server );
		productsLength.textContent = retrievedMap.size;
		productsLength.classList.add("text-purple", "bold"); 
	});
	
	document.getElementById('resource_products_delete')?.addEventListener('click', function()
	{	
		const productsLength = document.getElementById('resource_products_length');
		// delete products
		localStorage.removeItem('products');
		productsLength.textContent = 0 ;
	});

	
	document.getElementById('resource_products_show')?.addEventListener('click', async function()
	{	
		const productsLength = document.getElementById('resource_products_length');
		const productList = document.getElementById('local_products_list_div');
		const listElement = document.getElementById('products_data_list');
		if ( ! itemExists('products') ) return false;
		const dataMap = await get_Local_Storage_Item('products');
		productsLength.textContent = Object.keys(dataMap).length;

		for (const [key, value] of dataMap) 
		{
			// Create a new li element
			const listItem = document.createElement('li');
			listItem.classList.add('p-0');
			listItem.style.fontSize = '10px'; // 
			listItem.textContent = `${value.name}`;
			listElement.appendChild(listItem);
		}

		productList.style.display = 'block';
	});


	// ---------------------------------------------------------------------------------
	document.getElementById('resource_customers_download')?.addEventListener('click', async function()
	{	
		const from_server = true;
		const customersLength = document.getElementById('resource_customers_length');
		// download products
		const retrievedMap = await downloadResource('customers', from_server);
		customersLength.textContent = retrievedMap.size;
		customersLength.classList.add("text-purple", "bold"); 
	});
	
	document.getElementById('resource_customers_delete')?.addEventListener('click', function()
	{	
		const productsLength = document.getElementById('resource_customers_length');
		// delete products
		localStorage.removeItem('customers');
		productsLength.textContent = 0 ;
	});

	
	document.getElementById('resource_customers_show')?.addEventListener('click', async function()
	{	
		const customersLength 	= document.getElementById('resource_customers_length');
		const customerList 		= document.getElementById('local_customers_list_div');
		const listElement 		= document.getElementById('customers_data_list');
		if ( ! itemExists('customers') ) return false;
		const dataMap = await get_Local_Storage_Item('customers');
		customersLength.textContent = Object.keys(dataMap).length;
		
		for (const [key, value] of dataMap) 
		{
			// Create a new li element
			const listItem = document.createElement('li');
			listItem.classList.add('p-0');
			listItem.style.fontSize = '10px'; // 
			listItem.textContent = `${value.name}`;
			listElement.appendChild(listItem);
		}

		customerList.style.display = 'block';
	});

	// ---------------------------------------------------------------------------------
	document.getElementById('resource_uom_download')?.addEventListener('click', async function()
	{	
		const from_server = true;
		const uomsLength = document.getElementById('resource_uom_length');
		// download products
		const retrievedMap = await downloadResource('uoms', from_server);
		uomsLength.textContent = retrievedMap.size;
		uomsLength.classList.add("text-purple", "bold");  
	});
	
	
	document.getElementById('resource_uom_delete')?.addEventListener('click', function()
	{	
		const productsLength = document.getElementById('resource_uom_length');
		// delete products
		localStorage.removeItem('uoms');
		productsLength.textContent = 0 ;
	});

	
	document.getElementById('resource_uom_show')?.addEventListener('click', async function()
	{	
		const customersLength 	= document.getElementById('resource_uom_length');
		const customerList 		= document.getElementById('local_uoms_list_div');
		const listElement 		= document.getElementById('uoms_data_list');
		if ( ! itemExists('uoms') ) return false;
		const dataMap = await get_Local_Storage_Item('uoms');
		customersLength.textContent = Object.keys(dataMap).length;
		
		for (const [key, value] of dataMap) 
		{
			// Create a new li element
			const listItem = document.createElement('li');
			listItem.classList.add('p-0');
			listItem.style.fontSize = '10px'; // 
			listItem.textContent = `${value.name}`;
			listElement.appendChild(listItem);
		}

		customerList.style.display = 'block';
	});

	
	
	function getResourceSize(elm)
	{
		if(!elm) return false;
		if ( ! itemExists(elm) ) return 0;
		const dataMap = get_Local_Storage_Item(elm);
		const size = Object.keys(dataMap).length;
		return size;
	}