import { Box, Divider, List, ListItem, ListItemButton, ListItemIcon, ListItemText } from '@mui/material'
import React from 'react'
import { Link } from 'react-router-dom'

const SideBar = ({ toggleDrawer }) => {
  const optionList = [
    // { 'option': 'Gamestats Data Comparison', 'path': 'data-tally/midway/aggregated-games' },
    { 'option': 'Data Comparison', 'path': 'data-tally/midway/playerstats' },
    // { 'option': 'Gamestats Raw Data Pull', 'path': 'raw/aggregated-games' },
    { 'option': 'Raw Data Pull', 'path': 'raw/playerstats' },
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