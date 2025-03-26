import React, { useState } from "react";
import { AppBar, Box, Button, Drawer, IconButton, Toolbar, Typography } from "@mui/material";
import { Outlet } from "react-router-dom";
import MenuIcon from "@mui/icons-material/Menu";
import SideBar from "./SideBar";

const Layout = () => {
  const [sideBar, setSideBar] = useState(false);

  const toggleDrawer =
    (open: boolean) =>
      (event: React.KeyboardEvent | React.MouseEvent) => {
        if (
          event.type === 'keydown' &&
          ((event as React.KeyboardEvent).key === 'Tab' ||
            (event as React.KeyboardEvent).key === 'Shift')
        ) {
          return;
        }

        setSideBar(open);
      };

  return (
    <Box>
      <AppBar position="static" sx={{ mb: "1em" }}>
        <Toolbar>
          <IconButton
            size="large"
            edge="start"
            color="inherit"
            aria-label="menu"
            sx={{ mr: 2, color: "white" }}
            onClick={toggleDrawer(true)}
          >
            <MenuIcon />
          </IconButton>
          <Typography variant="h6" component="div" sx={{ flexGrow: 1 }}>
            Tally Checker
          </Typography>
          {/* <Button color="inherit">Login</Button> */}
        </Toolbar>
      </AppBar>

      <Drawer
        anchor={'left'}
        open={sideBar}
        onClose={toggleDrawer(false)}
      >
        <SideBar toggleDrawer={toggleDrawer} />
      </Drawer>

      <Outlet />
    </Box>
  );
};

export default Layout;
