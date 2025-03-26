import { Box, Divider, List, ListItem, ListItemButton, ListItemIcon, ListItemText } from '@mui/material'
import React from 'react'
import { Link } from 'react-router-dom'

const SideBar = ({ toggleDrawer }) => {
  const optionList = [
    { 'option': 'Midway Integration', 'path': 'midway' },
    // TO DO: Implement GAMKIOSK
    // { 'option': 'Gamkiosk Integration', 'path': 'gamkiosk' },
    { 'option': 'Raw Data Pull', 'path': 'raw' },
    { 'option': 'Log Records', 'path': 'log-record' },
  ]

  return (
    <Box
      sx={{ width: "20vw" }}
      role="presentation"
      onClick={toggleDrawer(false)}
      onKeyDown={toggleDrawer(false)}
    >
      <List sx={{ mt: "1.5rem" }}>
        {optionList.map((element, index) => (
          <ListItem key={index} disablePadding>
            <ListItemButton sx={{ pl: "2rem" }} component={Link} to={`/${element.path}`} >
              <ListItemText primary={element.option} />
            </ListItemButton>
          </ListItem>
        ))}
      </List>
    </Box>
  )
}

export default SideBar