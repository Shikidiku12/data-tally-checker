import {
  AppBar,
  Box,
  Button,
  Dialog, 
  IconButton, 
  Paper, 
  Slide, 
  Table, 
  TableBody, 
  TableCell, 
  TableContainer, 
  TableHead, 
  TableRow, 
  Toolbar, 
  Typography
} from '@mui/material';
import axios from 'axios';
import React, { useEffect, useState } from 'react';
import ReadMoreIcon from '@mui/icons-material/ReadMore';
import CloseIcon from '@mui/icons-material/Close';
import { TransitionProps } from '@mui/material/transitions';

const Transition = React.forwardRef(function Transition(
  props: TransitionProps & {
    children: React.ReactElement<unknown>;
  },
  ref: React.Ref<unknown>,
) {
  return <Slide direction="up" ref={ref} {...props} />;
});

const LogRecord = () => {
  const [logData, setLogData] = useState([]);
  const [openDialog, setOpenDialog] = React.useState(false);
  const [dialogData, setDialogData] = useState([]);

  const handleClickOpenDialog = (key) => {
    setDialogData(logData[key]);
    setOpenDialog(true);
  };

  const handleClose = () => {
    setOpenDialog(false);
  };

  useEffect(() => {
    axios.get(`${import.meta.env.VITE_API_URL}/api/log-record`)
      .then(response => {
        setLogData(response.data[0]);
      })
      .catch(error => {
        console.error("Error fetching data:", error);
      });
  }, []);

  console.log(logData[0]);

  return (
    <Box sx={{ p: "1rem" }}>
      <Typography sx={{ mb: "1rem", fontWeight: 500, fontSize: "1.2rem" }}>Log Record</Typography>
      <Box sx={{ px: "1rem" }}>
        <TableContainer component={Paper}>
          <Table sx={{ minWidth: 650 }} size="small" aria-label="a dense table">
            <TableHead>
              <TableRow>
                <TableCell>Date</TableCell>
                <TableCell align="right">Log Ticket</TableCell>
                <TableCell align="right">Platform</TableCell>
                <TableCell align="right">Message</TableCell>
                <TableCell align="right">Status</TableCell>
                <TableCell align="right">Details</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {logData.map((row, key) => (
                <TableRow
                  key={key}
                  sx={{ '&:last-child td, &:last-child th': { border: 0 } }}
                >
                  <TableCell component="th" scope="row">{row.created_at}</TableCell>
                  <TableCell align="right">{row.log_ticket}</TableCell>
                  <TableCell align="right">{row.platform}</TableCell>
                  <TableCell align="right">{row.log_message}</TableCell>
                  <TableCell align="right">{row.status}</TableCell>
                  <TableCell align="right">
                    <Button variant="outlined" onClick={() => handleClickOpenDialog(key)}>
                      <ReadMoreIcon />
                    </Button>
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </TableContainer>
      </Box>

      <Dialog
        fullScreen
        open={openDialog}
        onClose={handleClose}
        TransitionComponent={Transition}
      >
        <AppBar sx={{ position: 'relative' }}>
          <Toolbar>
            <IconButton
              edge="start"
              color="inherit"
              onClick={handleClose}
              aria-label="close"
            >
              <CloseIcon />
            </IconButton>
            <Typography sx={{ ml: 2, flex: 1 }} variant="h6" component="div">
              Log Record - {dialogData.log_ticket}
            </Typography>
          </Toolbar>
        </AppBar>
        <TableContainer component={Paper} sx={{
          overflowX: 'auto',
          maxWidth: '120vw',
          margin: '0 auto',
        }}>
          <Table sx={{ minWidth: 650, tableLayout: 'auto' }} aria-label="simple table">
            <TableHead>
              <TableRow>
                <TableCell>Date</TableCell>
                <TableCell >Log Ticket</TableCell>
                <TableCell >Platform</TableCell>
                <TableCell >Message</TableCell>
                <TableCell >Status</TableCell>
                <TableCell >Request</TableCell>
                <TableCell >Response</TableCell>
                <TableCell >Metadata</TableCell>
                <TableCell >Endpoint</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              <TableRow
                sx={{ '&:last-child td, &:last-child th': { border: 0 } }}
              >
                <TableCell component="th" scope="row" sx={{ maxWidth: "5vw", wordWrap: 'break-word', whiteSpace: 'normal', }}>{dialogData.created_at}</TableCell>
                <TableCell sx={{ maxWidth: "5vw", wordWrap: 'break-word', whiteSpace: 'normal', }}>{dialogData.log_ticket}</TableCell>
                <TableCell >{dialogData.platform}</TableCell>
                <TableCell sx={{ maxWidth: "5vw", wordWrap: 'break-word', whiteSpace: 'normal', }}>{dialogData.log_message}</TableCell>
                <TableCell >{dialogData.status}</TableCell>
                <TableCell sx={{ maxWidth: "15vw", wordWrap: 'break-word', whiteSpace: 'normal', }}>{dialogData.request_body}</TableCell>
                <TableCell sx={{ maxWidth: "15vw", wordWrap: 'break-word', whiteSpace: 'normal', }}>{dialogData.response_body}</TableCell>
                <TableCell sx={{ maxWidth: "15vw", wordWrap: 'break-word', whiteSpace: 'normal', }}>{dialogData.meta_data}</TableCell>
                <TableCell sx={{ maxWidth: "15vw", wordWrap: 'break-word', whiteSpace: 'normal', }}>{dialogData.endpoint}</TableCell>
              </TableRow>
            </TableBody>
          </Table>
        </TableContainer>
      </Dialog>
    </Box>
  )
}

export default LogRecord